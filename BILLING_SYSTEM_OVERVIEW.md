# Complete Billing System Overview

## 🎯 System Architecture

The billing system uses **Paystack** for payment processing with **automatic recurring billing** based on subscription plan intervals.

---

## 📋 Subscription Lifecycle States

```
pending → active → (renewal cycle) → expired/canceled
```

### Status Definitions:
- **`pending`**: Subscription created, payment initiated but not confirmed
- **`active`**: Payment confirmed, user has access, recurring billing enabled
- **`expired`**: Payment failed 3+ times OR `ends_at` date passed
- **`canceled`**: User or admin manually canceled

---

## 🔄 Complete Billing Flow

### **Phase 1: Initial Subscription Purchase**

#### Step 1: User Selects Plan
- User visits `/subscription/plans`
- Selects a subscription plan
- Clicks "Subscribe"

#### Step 2: Subscription Initialization (`SubscriptionController::subscribe()`)
```php
1. Validates plan exists
2. Checks if user already has active subscription (blocks if yes)
3. Creates/retrieves Paystack customer code
4. Creates subscription record with status='pending'
5. Initializes Paystack payment:
   - Amount: plan->price * 100 (converted to cents)
   - Currency: USD
   - Requests authorization for recurring billing
6. Redirects user to Paystack checkout page
```

**Database State:**
```
subscriptions:
├── status: 'pending'
├── paystack_reference: 'ref_xxx'
├── paystack_customer_code: 'CUS_xxx'
└── ends_at: NULL (not set yet)
```

#### Step 3: User Completes Payment on Paystack
- User enters card details on Paystack
- Paystack processes payment
- User redirected back to `/subscription/callback`

#### Step 4: Payment Callback (`SubscriptionController::paymentCallback()`)
```php
1. Verifies payment with Paystack using reference
2. Saves paystack_authorization_code (for recurring billing)
3. Creates Paystack subscription (optional, for Paystack's own recurring)
4. Redirects to billing page
```

**Database State:**
```
subscriptions:
├── status: 'pending' (still pending until webhook)
├── paystack_authorization_code: 'AUTH_xxx' ✅ SAVED
└── paystack_subscription_code: 'SUB_xxx' (if created)
```

#### Step 5: Paystack Webhook (`PaystackWebhookController::handleChargeSuccess()`)
```php
Event: 'charge.success'
1. Finds subscription by reference
2. Saves authorization code (if not already saved)
3. If status='pending':
   - Calculates end date: now() + plan->billing_interval (days)
   - Sets status='active'
   - Sets started_at, ends_at, next_billing_date
   - Sends confirmation email
```

**Database State (Final):**
```
subscriptions:
├── status: 'active' ✅
├── started_at: '2025-01-15 10:00:00'
├── ends_at: '2025-02-14 10:00:00' (30 days later if billing_interval=30)
├── next_billing_date: '2025-02-14 10:00:00'
├── paystack_authorization_code: 'AUTH_xxx' ✅
└── failed_payment_attempts: 0
```

---

### **Phase 2: Recurring Billing (Automated)**

#### Scheduled Command: `ProcessRecurringBilling`
**Runs:** Daily at 2:00 AM (configured in `app/Console/Kernel.php`)

#### Process Flow:
```php
1. Finds subscriptions due for billing:
   - status = 'active'
   - paystack_authorization_code IS NOT NULL
   - next_billing_date <= now()
   - failed_payment_attempts < 3

2. For each subscription:
   a. Charges card using saved authorization code
   b. If successful:
      - Extends subscription: ends_at + billing_interval (days)
      - Updates next_billing_date
      - Resets failed_payment_attempts
      - Sends renewal email
   c. If failed:
      - Increments failed_payment_attempts
      - Sets last_retry_at = now()
      - Sends payment failed email
      - If attempts >= 3:
         → Marks subscription as 'expired'
         → User loses access
```

#### Example Calculation:
```php
Plan: Premium Plan
billing_interval: 30 days
Current ends_at: 2025-02-14
After successful renewal:
  New ends_at: 2025-03-16 (30 days added)
  next_billing_date: 2025-03-16
```

---

### **Phase 3: Failed Payment Handling**

#### Retry Logic:
```
Attempt 1: Payment fails
  → failed_payment_attempts = 1
  → last_retry_at = now()
  → next_billing_date = tomorrow (retry next day)
  → Email sent: Payment Failed

Attempt 2: Payment fails (next day)
  → failed_payment_attempts = 2
  → last_retry_at = now()
  → next_billing_date = tomorrow (retry again)
  → Email sent: Payment Failed

Attempt 3: Payment fails (next day)
  → failed_payment_attempts = 3
  → status = 'expired' ❌
  → User loses access immediately
  → Email sent: Subscription Expired
```

#### Protection Against Duplicate Processing:
- Checks `last_retry_at` - if already processed today, skips
- Prevents multiple charges on same day

---

## 💰 Billing Interval System

### How It Works:
Each subscription plan has a `billing_interval` field (stored in days):
- **Monthly Plan**: `billing_interval = 30`
- **Quarterly Plan**: `billing_interval = 90`
- **Yearly Plan**: `billing_interval = 365`

### Where It's Used:
1. **Initial Activation** (Webhook):
   ```php
   ends_at = now() + billing_interval days
   ```

2. **Recurring Renewal** (ProcessRecurringBilling):
   ```php
   new_ends_at = current_ends_at + billing_interval days
   ```

3. **Webhook Renewal** (if Paystack sends charge.success for renewal):
   ```php
   new_ends_at = current_ends_at + billing_interval days
   ```

### Default Fallback:
If `billing_interval` is NULL or not set, defaults to **30 days**.

---

## 🔐 Access Control

### How Access is Checked:

#### Method: `User::hasActiveSubscription()`
```php
Checks for subscription where:
- status = 'active'
- AND (ends_at IS NULL OR ends_at > now())
```

#### Middleware: `CheckSubscription`
```php
1. Checks if user is logged in
2. Checks for expired subscription → redirects to /expired page
3. Checks hasActiveSubscription() → redirects to plans if false
4. Allows access if subscription is active
```

#### Usage in Views:
```blade
@php
    $userHasSubscription = auth()->check() && auth()->user()->hasActiveSubscription();
@endphp

@if(!$userHasSubscription)
    <!-- Show blur overlay, premium notice -->
@endif
```

---

## 📧 Email Notifications

### Email Types:
1. **SubscriptionConfirmation**: Sent when subscription activated
2. **SubscriptionRenewal**: Sent when recurring payment succeeds
3. **PaymentFailed**: Sent when payment fails (before expiration)
4. **SubscriptionCancelled**: Sent when subscription is canceled

---

## 🛠️ Admin Features

### Manual Subscription Assignment (`Admin\UsersController`)
- Admin can manually assign subscriptions to users
- Automatically cancels existing active subscriptions
- Sets custom duration (1-12 months)
- Can create as 'active' or 'pending'

### Subscription Management (`Admin\SubscriptionManagementController`)
- View all subscriptions
- Cancel subscriptions
- Reactivate expired/canceled subscriptions
- Extend subscription duration
- Bulk actions

---

## ⚙️ Scheduled Tasks (Cron Jobs)

### Required Cron Job:
```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

### Scheduled Commands:
1. **`subscription:process-billing`**
   - Runs: Daily at 2:00 AM
   - Purpose: Process recurring billing for due subscriptions

### Optional Commands (Not Scheduled):
- **`subscriptions:process-expired`**: Manually mark expired subscriptions (fixed to exclude NULL ends_at)

---

## 🔄 Webhook Events Handled

### Paystack Webhook Endpoint: `/webhook/paystack`

#### Events:
1. **`charge.success`**
   - Handles: Initial payment + recurring renewals
   - Actions: Activates subscription or extends renewal

2. **`subscription.create`**
   - Handles: Paystack subscription creation confirmation
   - Actions: Logging only

3. **`subscription.disable`**
   - Handles: Subscription disabled in Paystack
   - Actions: Cancels subscription in system

4. **`invoice.payment_failed`**
   - Handles: Recurring payment failure
   - Actions: Increments failed attempts, expires after 3 failures

5. **`invoice.create`**
   - Handles: Invoice creation (upcoming renewal)
   - Actions: Logging only

### Webhook Security:
- Signature verification using Paystack secret key
- Idempotency check (prevents duplicate processing)
- Records all webhook events in `webhook_events` table

---

## 📊 Key Database Fields

### `subscriptions` Table:
```sql
- status: 'pending' | 'active' | 'expired' | 'canceled'
- started_at: When subscription became active
- ends_at: When subscription expires (calculated from billing_interval)
- next_billing_date: When next charge should occur
- paystack_authorization_code: Saved for recurring billing
- failed_payment_attempts: Counter for retry logic (max 3)
- last_retry_at: Prevents duplicate processing on same day
```

### `subscription_plans` Table:
```sql
- billing_interval: Number of days between renewals (e.g., 30, 90, 365)
- price: Price in USD (stored as decimal)
```

---

## 🚨 Important Notes

### Currency:
- All charges are in **USD ($)**
- Paystack automatically converts and settles in **Naira (NGN)** by default
- Can be configured for USD settlement if needed

### Subscription Limits:
- **One active subscription per user** (enforced by database unique constraint)
- Users cannot subscribe to new plan if they have active subscription
- Must cancel or wait for expiration first

### Expiration Logic:
- Subscriptions expire when `ends_at <= now()`
- `ProcessExpiredSubscriptions` command marks them as expired (only if `ends_at` is NOT NULL)
- Users with expired subscriptions are redirected to `/expired` page

### Cancellation:
- User can cancel from billing page
- Admin can cancel from admin panel
- Paystack subscription is disabled (if exists)
- Access revoked immediately

---

## 🔍 Troubleshooting

### Common Issues:

1. **Subscriptions not renewing:**
   - Check cron job is running
   - Verify `paystack_authorization_code` is saved
   - Check `next_billing_date` is set correctly

2. **All subscriptions expired:**
   - Check if `ProcessExpiredSubscriptions` was run manually
   - Verify `ends_at` dates are correct
   - Check for timezone issues

3. **Payment failures:**
   - Check Paystack logs
   - Verify authorization code is valid
   - Check card expiration dates

4. **Webhook not working:**
   - Verify webhook URL in Paystack dashboard
   - Check CSRF exemption in `VerifyCsrfToken`
   - Review webhook logs

---

## 📝 Summary

The billing system is a **fully automated recurring subscription system** that:
- ✅ Charges users in USD via Paystack
- ✅ Automatically renews subscriptions based on plan's `billing_interval`
- ✅ Retries failed payments up to 3 times
- ✅ Expires subscriptions after 3 failed attempts
- ✅ Sends email notifications for all events
- ✅ Provides admin tools for manual management
- ✅ Uses webhooks for real-time payment updates
- ✅ Prevents duplicate processing with idempotency checks

**Key Innovation:** Uses plan's `billing_interval` (in days) instead of hardcoded monthly billing, allowing flexible billing cycles (monthly, quarterly, yearly, etc.).

