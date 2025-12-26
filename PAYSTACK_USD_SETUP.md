# Paystack USD Charging Setup

## Overview
Your application now charges customers in **USD ($)** while Paystack handles conversion and settlement in **Naira (NGN)** automatically.

## How It Works

### Customer Experience
- Customers see prices in **USD ($)** on all pages
- When they pay, Paystack processes the payment in **USD**
- Customer's card is charged in USD

### Settlement
- **Default**: Paystack automatically converts USD to NGN and settles in your Naira account
- **Alternative**: You can set up USD settlement if you have a USD domiciliary account (see below)

## Configuration

### Current Setup
✅ **Currency Display**: All prices shown in USD ($)
✅ **Paystack API**: Configured to charge in USD
✅ **Amount Format**: Amounts sent in cents (USD) - `price * 100`

### Paystack API Changes
All Paystack API calls now include:
```php
'currency' => 'USD',
'amount' => (int) ($plan->price * 100), // Amount in cents (USD)
```

**Updated Files:**
- `app/Http/Controllers/SubscriptionController.php` - subscribe() method
- `app/Console/Commands/ProcessRecurringBilling.php` - processSubscriptionBilling() method

## Paystack Dashboard Configuration

### Enable USD Payments
1. Log in to **Paystack Dashboard**: https://dashboard.paystack.com
2. Go to **Settings** → **API Keys & Webhooks**
3. Ensure **International Payments** is enabled
4. This allows Paystack to accept USD payments

### Settlement Options

#### Option 1: Auto-Convert to Naira (Default)
- **No action needed**
- Paystack automatically converts USD to NGN
- You receive Naira in your account
- Exchange rate determined by banks at time of transaction

#### Option 2: USD Settlement (Optional)
If you want to receive USD directly:

1. **Requirements:**
   - USD domiciliary account with Zenith Bank
   - Account must be verified

2. **Setup Steps:**
   - Go to **Settings** → **Accounts** tab
   - Click **"Add USD account"** beside USD currency
   - Select **Zenith Bank**
   - Enter your USD account details:
     - Account number
     - Branch code
     - Account name
   - Click **"Add bank account"**
   - Wait for Paystack Reviews team confirmation (within 24 hours)

3. **After Confirmation:**
   - USD payments will settle directly to your USD account
   - No automatic conversion to Naira

## Important Notes

### Exchange Rates
- Exchange rates are determined by banks at transaction time
- Rates may vary between transactions
- Check Paystack dashboard for current rates

### Pricing in Database
- Store prices in USD in your database
- Example: $10.00 should be stored as `10.00` in the `price` field
- Paystack receives: `1000` (cents)

### Testing
- Use Paystack test cards for USD testing
- Test cards work with USD currency
- Verify amounts are charged correctly in USD

## Updated Views (All Now Show USD)

✅ `resources/views/subscription/billing.blade.php`
✅ `resources/views/subscription/plans.blade.php`
✅ `resources/views/emails/subscription-confirmation.blade.php`
✅ `resources/views/emails/subscription-renewal.blade.php`
✅ `resources/views/admin/subscription-plans/index.blade.php`
✅ `resources/views/admin/subscription-plans/create.blade.php`
✅ `resources/views/admin/subscription-plans/edit.blade.php`
✅ `resources/views/billing/info.blade.php`
✅ `resources/views/admin/users/billing.blade.php`

## Testing Checklist

- [ ] Update subscription plan prices to USD values in admin panel
- [ ] Test subscription purchase with USD amount
- [ ] Verify Paystack checkout shows USD
- [ ] Check webhook receives USD transaction
- [ ] Verify settlement in Paystack dashboard
- [ ] Test recurring billing with USD

## Support

For Paystack USD support:
- **Documentation**: https://support.paystack.com/hc/en-us/articles/360009882000
- **Paystack Support**: support@paystack.com

---

**Last Updated:** December 2025

