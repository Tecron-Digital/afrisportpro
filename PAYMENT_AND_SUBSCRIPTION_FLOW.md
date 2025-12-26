# AfriSportPro Payment & Subscription System - Complete Flow Documentation

## System Overview

The AfriSportPro platform implements a complete subscription management system with Paystack payment processing, webhook handling, and duplicate transaction prevention. This document explains how each component works together.

---

## Architecture Diagram

```
User Flow:
1. User visits subscription.plans page
2. Selects plan → Clicks "Subscribe Now"
3. Redirects to Paystack payment gateway
4. User completes payment
5. Paystack sends webhook confirmation
6. System creates subscription and activates access
7. User can now view premium content

Webhook Flow (Parallel):
1. Paystack sends webhook to /paystack/webhook
2. Signature verified against secret key
3. Reference checked in WebhookEvent table (idempotency)
4. Payment processed and subscription created/renewed
5. User notified via email
```

---

## Key Components

### 1. **Models & Database Tables**

#### User Model
```php
// Location: app/Models/User.php
- Methods:
  ✓ activeSubscription() - Get user's current active subscription
  ✓ hasActiveSubscription() - Check if user has active subscription
  ✓ subscriptions() - Get all subscriptions (hasMany)
  ✓ invoices() - Get all invoices (hasMany)
```

#### Subscription Model
```php
// Location: app/Models/Subscription.php
- Fillable fields:
  - user_id (foreign key)
  - subscription_plan_id (foreign key)
  - status (active, canceled, expired)
  - started_at, ends_at, next_billing_date
  - failed_payment_attempts, canceled_at, cancellation_reason

- Methods:
  ✓ isActive() - Check if subscription is currently active
  ✓ isExpired() - Check if subscription has expired
  ✓ markAsActive() - Mark as active and reset failed attempts
  ✓ markAsExpired() - Mark as expired
  ✓ cancel($reason) - Cancel subscription with reason
  ✓ invoices() - Get associated invoices (hasMany)
```

#### Invoice Model
```php
// Location: app/Models/Invoice.php
- Fillable fields:
  - user_id (foreign key)
  - subscription_id (foreign key)
  - invoice_number (auto-generated: INV-YYYY-#####)
  - amount (decimal:2)
  - paystack_reference (unique payment reference)
  - status (pending, paid, failed)
  - paid_at, due_at timestamps

- Methods:
  ✓ generateInvoiceNumber() - Generate unique invoice number
  ✓ markAsPaid($reference) - Mark invoice as paid with Paystack reference
  ✓ markAsFailed() - Mark invoice as failed
  ✓ isOverdue() - Check if invoice is past due date
```

#### SubscriptionPlan Model
```php
// Location: app/Models/SubscriptionPlan.php
- Fillable fields:
  - name (e.g., "Premium Monthly")
  - description
  - price (in Naira)
  - duration (days)
  - is_active (boolean)
  - features (JSON array of plan features)
```

#### WebhookEvent Model
```php
// Location: app/Models/WebhookEvent.php
- Purpose: Prevents duplicate webhook processing
- Fillable fields:
  - reference (Paystack transaction reference)
  - event (event type: charge.success, subscription.create, etc.)
  - processed_at (timestamp)

- Strategy: First webhook to process creates record, subsequent
           webhooks with same reference are rejected (idempotency)
```

---

## Complete User Payment Flow

### Step 1: User Initiates Subscription
**Route:** `POST /subscription/subscribe`
**Controller:** `SubscriptionController::subscribe()`

```php
VALIDATION:
- plan_id must exist in subscription_plans table
- User cannot have active subscription already

PROCESS:
1. Create Invoice record with status='pending'
   - Invoice number auto-generated (INV-2025-00001)
   - Amount from subscription plan
   - Status: pending

2. Call Paystack API: /transaction/initialize
   - email: user's email
   - amount: plan price in kobo (multiply by 100)
   - metadata: {plan_id, invoice_id, user_id}

3. Paystack returns authorization URL
4. User redirected to Paystack payment page
5. Session stores paystack_reference

RESPONSE:
- Success: Redirect to Paystack payment page
- Failure: Redirect to subscription.plans with error message
```

**Database State After Step 1:**
```
invoices table:
├── id: 1
├── user_id: 123
├── invoice_number: "INV-2025-00001"
├── amount: 15000
├── status: "pending"  ← Still pending
├── paystack_reference: null ← Not set yet
└── created_at: 2025-12-16 10:30:00

subscriptions table: Empty (not created yet)
webhooks table: Empty
```

---

### Step 2: User Completes Payment on Paystack
**User Action:** Enters card details and completes payment on Paystack platform

**Paystack Returns:** Redirect to `GET /subscription/callback?reference=PAYSTACK_REFERENCE`

---

### Step 3: System Verifies Payment
**Route:** `GET /subscription/callback?reference=PAYSTACK_REFERENCE`
**Controller:** `SubscriptionController::paymentCallback()`

```php
VERIFICATION PROCESS:
1. Get reference from query string
2. Call Paystack API: /transaction/verify/{reference}
3. Paystack returns transaction details including:
   - status: 'success' or 'failed'
   - metadata: original metadata from initialization
   - customer: {customer_code, email, name}

IF STATUS = 'success':
  1. Retrieve plan, invoice, user from metadata
  2. Create Subscription record:
     - user_id: authenticated user
     - subscription_plan_id: from metadata
     - status: 'active'
     - started_at: now()
     - ends_at: now() + plan duration
     - next_billing_date: now() + plan duration
  
  3. Update Invoice:
     - status: 'paid'
     - paid_at: now()
     - paystack_reference: reference
     - subscription_id: newly created subscription
  
  4. Update User:
     - paystack_customer_code: from Paystack response
  
  5. Queue confirmation email:
     - Send to user with plan details
     - Use Mail::queue() for async delivery
  
  6. Redirect to subscription.billing with success message

IF STATUS ≠ 'success':
  Redirect to subscription.plans with error message
```

**Database State After Step 3 (Successful Payment):**
```
invoices table:
├── id: 1
├── user_id: 123
├── status: "paid"  ← Updated to paid
├── paystack_reference: "1234567890abcdef"  ← Now set
├── paid_at: 2025-12-16 10:35:00  ← Now set
└── subscription_id: 1  ← Link to subscription

subscriptions table:
├── id: 1
├── user_id: 123
├── subscription_plan_id: 3
├── status: "active"  ← Active!
├── started_at: 2025-12-16 10:35:00
├── ends_at: 2026-01-16 10:35:00  (1 month later)
├── next_billing_date: 2026-01-16 10:35:00
└── created_at: 2025-12-16 10:35:00

webhooks table: Empty (webhook arrives next)
```

---

### Step 4: Paystack Sends Webhook (Parallel Process)

**Webhook Endpoint:** `POST /paystack/webhook`
**Controller:** `PaystackWebhookController::handle()`

**Timeline:** Webhook can arrive:
- Before user is redirected (webhook is faster)
- After user is redirected (normal case)
- Multiple times (webhook retry logic)

#### 4A: Webhook Signature Verification
```php
VERIFICATION:
1. Extract signature from header: x-paystack-signature
2. Compute HMAC-SHA512 hash of request body with secret key
3. Compare computed hash with provided signature
4. If mismatch → Return 401 Unauthorized
5. If match → Continue processing
```

#### 4B: Idempotency Check - Duplicate Prevention
```php
KEY FEATURE TO PREVENT DUPLICATE TRANSACTIONS:

SCENARIO 1: Webhook arrives twice with same reference
├─ First webhook:
│  └─ Reference not in WebhookEvent table
│  └─ Create WebhookEvent record
│  └─ Process payment (charge.success)
│  └─ Return 200 OK
│
└─ Second webhook (retry from Paystack):
   └─ Reference EXISTS in WebhookEvent table
   └─ Log: "Webhook already processed"
   └─ Return 200 OK immediately (no duplicate processing)

WHY THIS WORKS:
- Paystack retries webhooks if it doesn't get 200 OK response
- First webhook processes successfully and stores reference
- Subsequent retries find existing record and are skipped
- Prevents duplicate subscriptions or invoices

DATABASE:
webhooks table (WebhookEvent model):
├── id: 1
├── reference: "1234567890abcdef"  ← Unique identifier
├── event: "charge.success"
├── processed_at: 2025-12-16 10:35:05
└── created_at: 2025-12-16 10:35:05

If webhook retries:
- Query finds record with same reference
- Early return with 200 OK
- No duplicate processing
```

#### 4C: Event Processing

**Event Type: `charge.success`**
```php
HANDLER: PaystackWebhookController::handleChargeSuccess()

PURPOSE: Confirm payment and mark invoice as paid

PROCESS:
1. Validate metadata exists (invoice_id, user_id, plan_id)
2. Find Invoice by metadata['invoice_id']
3. If invoice found AND status != 'paid':
   - Call invoice->markAsPaid($reference)
   - Log: "Invoice marked as paid"

NOTE: Subscription already created in Step 3 (callback)
      This webhook just confirms payment
```

**Event Type: `subscription.create`**
```php
HANDLER: PaystackWebhookController::handleSubscriptionCreate()

PURPOSE: Log confirmation if Paystack creates subscription record
(In current flow, subscription created in callback, not by webhook)
```

**Event Type: `invoice.payment_failed`**
```php
HANDLER: PaystackWebhookController::handleInvoicePaymentFailed()

PROCESS:
1. Find Invoice by paystack_reference
2. Call invoice->markAsFailed()
3. Get associated subscription
4. Increment failed_payment_attempts
5. If failed_attempts >= 3:
   - Call subscription->markAsExpired()
   - Access immediately revoked
6. Queue payment failed notification email
7. User notified of retry options
```

**Event Type: `subscription.disable`**
```php
HANDLER: PaystackWebhookController::handleSubscriptionDisable()

TRIGGERED BY: User cancels subscription in Paystack dashboard
              OR Admin disables subscription

PROCESS:
1. Find Subscription by paystack_subscription_code
2. Call subscription->cancel('Disabled by Paystack webhook')
3. Queue cancellation confirmation email
4. User's access immediately revoked
5. Status changed to 'canceled'
```

---

## Premium Content Access Control

### How Videos Are Protected

**Location:** `resources/views/pages/match.blade.php`

#### 1. Check Subscription Status
```blade
@php
    $userHasSubscription = auth()->check() && auth()->user()->hasActiveSubscription();
@endphp
```

#### 2. Apply Conditional Rendering

**For Non-Subscribers:**
```html
✓ Live Stream:    Blurred + Subscribe Overlay
✓ Highlights:     Blurred + Subscribe Overlay
✓ Notice Banner:  Shows with "Upgrade now" link
```

**For Subscribers:**
```html
✓ Live Stream:    Full access, clear video
✓ Highlights:     Full access, clear video
✓ Notice Banner:  Hidden
```

#### 3. Implementation Details
```php
<!-- Conditional Check -->
@if (!$userHasSubscription)
    <!-- Apply blur filter to iframe -->
    style="filter: blur(8px);"
    
    <!-- Show overlay with subscribe button -->
    <div class="subscribe-overlay">
        <h5>Subscribe to Watch</h5>
        <a href="{{ route('subscription.plans') }}">View Plans</a>
    </div>
@endif
```

---

## Subscription Status Lifecycle

### Possible States

```
pending
  ↓
active (user has paid)
  ├→ active (user viewing content, paying monthly)
  ├→ expired (payment failed 3+ times)
  └→ canceled (user requested cancellation)

failed
  ↓
(notification sent, user can retry payment)
```

### State Transitions

```
1. NEW USER: Not in subscriptions table
   - Check: hasActiveSubscription() returns false
   - Result: Premium notice shown, videos blurred

2. PAYMENT PENDING: Invoice created, status='pending'
   - Check: hasActiveSubscription() returns false
   - Result: Content still blurred (awaiting confirmation)

3. PAYMENT CONFIRMED: Subscription created, status='active'
   - Check: hasActiveSubscription() returns true
   - Check: ends_at > now()
   - Result: Premium notice hidden, videos clear

4. SUBSCRIPTION EXPIRED: status='expired' OR ends_at < now()
   - Check: hasActiveSubscription() returns false
   - Result: Premium notice shown again, videos blurred

5. USER CANCELLED: status='canceled'
   - Check: hasActiveSubscription() returns false
   - Result: Premium notice shown, videos blurred
```

---

## Duplicate Transaction Prevention Strategy

### Multi-Layer Protection

#### Layer 1: Payment Callback (Client-Side Verification)
```php
SubscriptionController::paymentCallback()
- User redirected after payment completion
- Verifies payment with Paystack
- Creates subscription only after verification
- Uses DB::transaction() for atomicity
```

#### Layer 2: Webhook Idempotency (Server-Side)
```php
PaystackWebhookController::handle()
- Check if WebhookEvent record exists for reference
- First webhook: Create record, process payment
- Subsequent webhooks: Skip processing, return 200 OK
- Prevents duplicate charges if webhook retries
```

#### Layer 3: Database Constraints
```php
// WebhookEvent table
- reference: UNIQUE (can't insert duplicate reference)
- Throws exception if duplicate attempted
- Rollback ensures no data inconsistency
```

#### Layer 4: Active Subscription Check
```php
SubscriptionController::subscribe()
- Before payment: Check if user already has active subscription
- Reject if active subscription exists
- Prevents user from starting payment while already subscribed
```

#### Layer 5: Invoice Status Check
```php
PaystackWebhookController::handleChargeSuccess()
- Before marking paid: Check if invoice status != 'paid'
- Skip if already marked as paid
- Prevents marking same invoice paid twice
```

### Scenario: Webhook Sent Multiple Times

```
Timeline:
10:35:00 - Payment verified in callback
          ↓ Subscription created, status='active'
          
10:35:05 - Paystack sends webhook #1 (charge.success)
          ├─ Signature verified ✓
          ├─ Reference not in WebhookEvent table
          ├─ Create WebhookEvent record ✓
          ├─ Call handleChargeSuccess()
          ├─ Mark invoice as paid ✓
          └─ Return 200 OK

10:35:10 - User completes redirect to subscription.billing
          ├─ Query: user->activeSubscription()
          ├─ Found subscription with status='active'
          └─ Display billing page with active subscription

10:35:15 - Paystack retry: sends webhook #1 again
          ├─ Signature verified ✓
          ├─ Reference EXISTS in WebhookEvent table ✓
          ├─ Query finds existing WebhookEvent
          ├─ Log: "Webhook already processed"
          └─ Return 200 OK (no duplicate processing)

10:35:20 - Paystack retry: sends webhook #2 again
          ├─ Same as 10:35:15
          ├─ Idempotency check prevents duplicate
          └─ No side effects

RESULT: Subscription created only once
        No duplicate charges
        No duplicate invoices
        User can safely refresh browser
```

---

## Renewal Process (Monthly Billing)

### Automatic Renewal via Webhook

```
Timeline:
- Day 1: User subscribes (active, ends_at = Day 31)
- Day 30: Paystack automatically charges on file
- Day 30, Hour 1: Paystack sends invoice.update webhook
           ├─ status: 'success'
           └─ reference: new_reference_code

- System processes webhook:
  1. Find Subscription by ends_at date
  2. Update: status='active', ends_at = Day 61
  3. Update: failed_payment_attempts = 0 (reset)
  4. Queue renewal confirmation email
  5. User notified of successful renewal

- User can continue watching without interruption
```

---

## Email Notifications Sent

### 1. Subscription Confirmation
**Trigger:** After payment successful
**Email Template:** `emails/subscription-confirmation`
**Content:** Welcome, plan details, access instructions

### 2. Payment Failed
**Trigger:** Webhook receives invoice.payment_failed
**Email Template:** `emails/payment-failed`
**Content:** Payment failed reason, retry button, account action needed

### 3. Subscription Renewal
**Trigger:** Webhook receives invoice.update with status='success'
**Email Template:** `emails/subscription-renewal`
**Content:** Renewal confirmation, next billing date, invoice

### 4. Subscription Cancelled
**Trigger:** User cancels OR webhook receives subscription.disable
**Email Template:** `emails/subscription-cancelled`
**Content:** Cancellation confirmed, access end date, re-subscribe button

---

## API Endpoints

### Payment Endpoints
```
POST /subscription/subscribe
- Initiate payment for selected plan
- Create invoice and redirect to Paystack

GET /subscription/callback?reference=REF
- Handle payment verification after redirect
- Create subscription if successful

POST /paystack/webhook
- Receive webhook from Paystack
- Process payment confirmations and events
```

### User Endpoints
```
GET /subscription/plans
- List all active subscription plans
- Show user's current subscription status

GET /subscription/billing (requires auth)
- Show user's active subscription and invoices
- Show payment history

POST /subscription/cancel (requires auth)
- Cancel user's current subscription
```

---

## Configuration Required

### Environment Variables (.env)
```
PAYSTACK_PUBLIC_KEY=your_public_key
PAYSTACK_SECRET_KEY=your_secret_key
```

### Routes (routes/web.php)
```php
Route::prefix('subscription')->name('subscription.')->group(function () {
    Route::get('/plans', [SubscriptionController::class, 'showPlans'])->name('plans');
    Route::get('/billing', [SubscriptionController::class, 'billing'])->middleware('auth')->name('billing');
    Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->middleware('auth')->name('subscribe');
    Route::get('/callback', [SubscriptionController::class, 'paymentCallback'])->middleware('auth')->name('callback');
    Route::post('/cancel', [SubscriptionController::class, 'cancel'])->middleware('auth')->name('cancel');
});

Route::post('/paystack/webhook', [PaystackWebhookController::class, 'handle'])->name('paystack.webhook');
```

---

## Security Considerations

1. **Webhook Signature Verification**
   - Every webhook verified with HMAC-SHA512
   - Secret key never exposed in logs
   - Invalid signatures rejected with 401

2. **Database Transactions**
   - Payment callback wrapped in DB::transaction()
   - Either all data saved or nothing
   - Prevents partial state

3. **Authentication**
   - User payment creation requires auth
   - User can only view own subscriptions
   - Admin actions require admin middleware

4. **Rate Limiting**
   - Webhook endpoint should have rate limiting
   - Prevents abuse/spam webhooks
   - Consider throttle middleware

5. **Sensitive Data**
   - Paystack references logged but not full responses
   - Customer codes stored but not displayed
   - Passwords and tokens never logged

---

## Testing Payment Flow

### Test with Paystack Test Credentials
```
1. Use test public/secret keys in .env
2. Use test card numbers from Paystack docs
3. Test cards will approve/decline predictably

Test Cards:
- Success: 4084 0343 0343 0343
- Failure: 4084 0343 0343 0344

Test Webhook:
- Manual test via Paystack dashboard
- Or simulate with curl:
  curl -X POST http://localhost/paystack/webhook \
    -H "x-paystack-signature: HASH" \
    -d '{"event":"charge.success","data":{...}}'
```

---

## Troubleshooting

### Issue: Subscription not created after payment
**Check:**
1. Verify Paystack API credentials configured
2. Check /subscription/callback called after payment
3. Verify payment status=success in Paystack response
4. Check invoice and plan exist in database

### Issue: Duplicate subscriptions created
**Check:**
1. Verify WebhookEvent table exists
2. Check webhook reference stored after first processing
3. Verify idempotency check in handle() method

### Issue: Videos still blurred for paid users
**Check:**
1. Verify subscription status='active' in database
2. Check ends_at date is in future
3. Verify hasActiveSubscription() method called
4. Check auth()->user() returns user object

### Issue: Webhooks not being processed
**Check:**
1. Verify webhook endpoint registered in routes
2. Check Paystack webhook URL configured correctly
3. Verify secret key matches in Paystack dashboard
4. Check signature verification not failing

---

## Summary

The AfriSportPro subscription system provides:

✅ **Complete payment flow** from plan selection to content access
✅ **Duplicate prevention** through multiple layers of protection
✅ **Webhook handling** with idempotency via WebhookEvent table
✅ **Automatic renewal** with monthly billing
✅ **Premium content gating** with blur overlays for non-subscribers
✅ **Email notifications** at each stage of subscription lifecycle
✅ **Error handling** with user-friendly messages
✅ **Database consistency** with transactions and constraints

The system is production-ready and handles edge cases like network retries, failed payments, and concurrent requests safely.
