# Hostinger Setup Guide - Cron Jobs & Webhooks

This guide explains how to set up Laravel scheduled tasks (cron jobs) and Paystack webhooks on Hostinger hosting.

---

## Table of Contents
1. [Setting Up Laravel Scheduler (Cron Job)](#setting-up-laravel-scheduler-cron-job)
2. [Setting Up Paystack Webhook](#setting-up-paystack-webhook)
3. [Testing Your Setup](#testing-your-setup)
4. [Troubleshooting](#troubleshooting)

---

## Setting Up Laravel Scheduler (Cron Job)

The Laravel scheduler needs to run every minute to execute scheduled tasks. On Hostinger, you'll set this up through the cPanel.

### Step 1: Access cPanel Cron Jobs

1. Log in to your **Hostinger hPanel** (or cPanel)
2. Navigate to **Advanced** → **Cron Jobs**
3. Or search for "Cron Jobs" in the search bar

### Step 2: Create a New Cron Job

1. Scroll down to **Add New Cron Job**
2. Choose **Common Settings**: Select **"Every Minute"** or use **Custom**
3. For **Custom** settings, use:
   ```
   * * * * *
   ```
   This means: every minute, every hour, every day, every month, every day of the week

### Step 3: Configure the Command

In the **Command** field, enter:

```bash
cd /home/u469574172/domains/afrisportpro.com/public_html && /usr/bin/php artisan schedule:run >> /dev/null 2>&1
```

**Important Notes:**
- Replace `/home/u469574172/domains/afrisportpro.com/public_html` with your actual project path
- The path should point to your Laravel project root (where `artisan` file is located)
- `/usr/bin/php` is typically the PHP CLI path on Hostinger (verify this if needed)
- `>> /dev/null 2>&1` suppresses output (remove if you want to see logs)

### Step 4: Find Your Project Path

To find your exact project path:

1. In cPanel, go to **File Manager**
2. Navigate to your project root (where `artisan`, `composer.json`, etc. are located)
3. The full path will be shown in the address bar or file properties
4. Common paths on Hostinger:
   - `/home/username/domains/yourdomain.com/public_html`
   - `/home/username/domains/yourdomain.com/public_html/afrisportpro` (if in subdirectory)

### Step 5: Verify PHP CLI Path

To find the correct PHP CLI path:

1. In cPanel, go to **Select PHP Version** or **PHP Configuration**
2. Note the PHP version (e.g., 8.1, 8.2)
3. Common paths:
   - `/usr/bin/php` (default)
   - `/opt/alt/php81/usr/bin/php` (for PHP 8.1)
   - `/opt/alt/php82/usr/bin/php` (for PHP 8.2)

You can also SSH into your server and run:
```bash
which php
```

### Step 6: Save the Cron Job

1. Click **Add New Cron Job** or **Create**
2. You should see a success message
3. The cron job will appear in your **Current Cron Jobs** list

### Alternative: Using SSH (If Available)

If you have SSH access, you can also set up the cron job directly:

```bash
crontab -e
```

Then add this line:
```
* * * * * cd /path/to/your/project && php artisan schedule:run >> /dev/null 2>&1
```

Save and exit (in nano: `Ctrl+X`, then `Y`, then `Enter`)

---

## Setting Up Paystack Webhook

Paystack needs to send webhook notifications to your Laravel application. You'll configure this in both Paystack and ensure your Laravel route is accessible.

### Step 1: Get Your Webhook URL

Your webhook URL should be:
```
https://yourdomain.com/webhook/paystack
```

Replace `yourdomain.com` with your actual domain name.

**Example:**
```
https://afrisportpro.com/webhook/paystack
```

### Step 2: Configure Webhook in Paystack Dashboard

1. Log in to your **Paystack Dashboard**: https://dashboard.paystack.com
2. Navigate to **Settings** → **API Keys & Webhooks**
3. Scroll down to **Webhooks** section
4. Click **Add Webhook URL** or **Edit** (if one exists)

### Step 3: Enter Webhook URL

1. Paste your webhook URL: `https://yourdomain.com/webhook/paystack`
2. Select the events you want to receive (or select **All Events**):
   - ✅ `charge.success` - When payment is successful
   - ✅ `invoice.payment_failed` - When recurring payment fails
   - ✅ `subscription.create` - When subscription is created
   - ✅ `subscription.disable` - When subscription is disabled
   - ✅ `invoice.create` - When invoice is created

3. Click **Save** or **Update Webhook**

### Step 4: Test the Webhook

Paystack provides a **Test Webhook** button. Click it to send a test event to your endpoint.

**Expected Response:**
- Status: `200 OK`
- Body: `{"success": true}`

### Step 5: Verify Webhook is Working

1. Check your Laravel logs: `storage/logs/laravel.log`
2. Look for entries like:
   ```
   Paystack webhook received
   Processing charge.success event
   ```

3. You can also check the **Webhook Logs** in Paystack dashboard to see delivery status

---

## Testing Your Setup

### Test Cron Job

1. **Check if cron is running:**
   - In cPanel, go to **Cron Jobs** → **Cron Logs**
   - Look for recent entries showing your command execution

2. **Test manually via SSH:**
   ```bash
   cd /path/to/your/project
   php artisan schedule:run
   ```

3. **Check scheduled tasks:**
   ```bash
   php artisan schedule:list
   ```
   This shows all scheduled tasks and when they run.

4. **Test specific command:**
   ```bash
   php artisan subscription:process-billing
   ```

### Test Webhook

1. **Use Paystack Test Webhook:**
   - In Paystack dashboard, click **Test Webhook**
   - Check your Laravel logs for the webhook event

2. **Manual test with curl:**
   ```bash
   curl -X POST https://yourdomain.com/webhook/paystack \
     -H "Content-Type: application/json" \
     -H "x-paystack-signature: test_signature" \
     -d '{"event":"charge.success","data":{"reference":"test123"}}'
   ```

3. **Check webhook logs in Paystack:**
   - Go to **Settings** → **API Keys & Webhooks** → **Webhook Logs**
   - See delivery status and response codes

---

## Troubleshooting

### Cron Job Issues

#### Issue: Cron job not running

**Solutions:**
1. **Verify path is correct:**
   ```bash
   # SSH into server and test
   cd /path/to/your/project
   php artisan schedule:list
   ```

2. **Check PHP CLI path:**
   - Try different PHP paths in cron command
   - Use full path: `/opt/alt/php82/usr/bin/php` instead of `/usr/bin/php`

3. **Check file permissions:**
   ```bash
   chmod +x artisan
   ```

4. **Check cron logs:**
   - In cPanel: **Cron Jobs** → **Cron Logs**
   - Look for error messages

5. **Test command manually:**
   ```bash
   cd /path/to/your/project && php artisan schedule:run
   ```

#### Issue: "Command not found" error

**Solution:**
- Use full paths for all commands
- Example:
  ```bash
  /opt/alt/php82/usr/bin/php /home/username/domains/domain.com/public_html/artisan schedule:run
  ```

#### Issue: Permissions denied

**Solution:**
```bash
chmod 755 artisan
chmod -R 775 storage bootstrap/cache
```

### Webhook Issues

#### Issue: Webhook returns 419 (CSRF Token Mismatch)

**Solution:**
- ✅ Already fixed! The webhook route is exempted in `app/Http/Middleware/VerifyCsrfToken.php`
- Verify the route is in the `$except` array:
  ```php
  protected $except = [
      'webhook/paystack',
  ];
  ```

#### Issue: Webhook returns 401 (Invalid Signature)

**Solution:**
1. **Verify Paystack secret key:**
   - Check `.env` file: `PAYSTACK_SECRET_KEY=sk_live_...` or `sk_test_...`
   - Ensure it matches the key in Paystack dashboard

2. **Check webhook signature verification:**
   - Paystack sends signature in `x-paystack-signature` header
   - Your code verifies this in `PaystackWebhookController::verifySignature()`

3. **Test with correct signature:**
   - Use Paystack's test webhook feature (it sends correct signature)

#### Issue: Webhook not receiving events

**Solutions:**
1. **Check webhook URL is accessible:**
   ```bash
   curl https://yourdomain.com/webhook/paystack
   ```
   Should return a response (even if error, means URL is reachable)

2. **Check Paystack webhook logs:**
   - Dashboard → Settings → Webhooks → View Logs
   - See if requests are being sent and what response they get

3. **Check Laravel logs:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

4. **Verify route exists:**
   ```bash
   php artisan route:list | grep webhook
   ```

5. **Check server firewall:**
   - Ensure Hostinger firewall allows incoming POST requests
   - Contact Hostinger support if needed

#### Issue: Webhook receives events but doesn't process

**Solutions:**
1. **Check idempotency:**
   - Webhook events are stored in `webhook_events` table
   - Duplicate events are ignored (by design)
   - Check if event was already processed

2. **Check Laravel logs:**
   ```bash
   tail -f storage/logs/laravel.log | grep -i webhook
   ```

3. **Verify database connection:**
   - Ensure database credentials in `.env` are correct
   - Test: `php artisan migrate:status`

---

## Important Notes

### Security

1. **Keep Paystack keys secret:**
   - Never commit `.env` file to git
   - Use different keys for test and production

2. **Webhook security:**
   - Webhook signature verification prevents unauthorized requests
   - Always verify signature in production

3. **Cron job security:**
   - Use specific user permissions if possible
   - Don't expose sensitive commands in cron logs

### Performance

1. **Cron job frequency:**
   - Laravel scheduler runs every minute
   - Actual tasks run at their scheduled times (e.g., daily at 2 AM)
   - This is efficient and recommended

2. **Webhook processing:**
   - Webhooks should respond quickly (< 5 seconds)
   - Heavy processing should be queued
   - Your webhook returns immediately and processes in background

### Monitoring

1. **Set up monitoring:**
   - Check cron logs regularly
   - Monitor Paystack webhook delivery status
   - Set up alerts for failed webhooks

2. **Log important events:**
   - Subscription activations
   - Payment failures
   - Billing retries

---

## Quick Reference

### Cron Job Command Template
```bash
* * * * * cd /home/username/domains/domain.com/public_html && /usr/bin/php artisan schedule:run >> /dev/null 2>&1
```

### Webhook URL Template
```
https://yourdomain.com/webhook/paystack
```

### Useful Commands

**Check scheduled tasks:**
```bash
php artisan schedule:list
```

**Run scheduler manually:**
```bash
php artisan schedule:run
```

**Process billing manually:**
```bash
php artisan subscription:process-billing
```

**Check routes:**
```bash
php artisan route:list | grep webhook
```

**View logs:**
```bash
tail -f storage/logs/laravel.log
```

---

## Support

If you encounter issues:

1. **Check Hostinger documentation:** https://www.hostinger.com/tutorials
2. **Contact Hostinger support:** Via hPanel or support ticket
3. **Check Laravel logs:** `storage/logs/laravel.log`
4. **Check Paystack dashboard:** Webhook logs and delivery status

---

**Last Updated:** December 2025

