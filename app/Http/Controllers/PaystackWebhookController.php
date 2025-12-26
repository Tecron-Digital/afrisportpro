<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\WebhookEvent;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class PaystackWebhookController extends Controller
{
    /**
     * Verify the webhook signature from Paystack.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    public function verifySignature(Request $request)
    {
        $hash = hash_hmac('sha512', $request->getContent(), config('services.paystack.secret_key'));
        return hash_equals($hash, $request->header('x-paystack-signature'));
    }

    /**
     * Handle incoming webhooks from Paystack.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handle(Request $request)
    {
        $reference = $request->input('data.reference');

        // Log incoming webhook
        Log::info('Paystack webhook received', [
            'event' => $request->input('event'),
            'reference' => $reference,
        ]);

        // Check if webhook already processed (idempotency)
        if ($reference && WebhookEvent::where('reference', $reference)->exists()) {
            Log::info('Webhook already processed', ['reference' => $reference]);
            return response()->json(['success' => true]);
        }

        // Verify the webhook signature
        if (!$this->verifySignature($request)) {
            Log::warning('Paystack webhook verification failed', [
                'signature' => $request->header('x-paystack-signature'),
            ]);
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $event = $request->input('event');
        $data = $request->input('data');

        // Record webhook event for idempotency
        if ($reference) {
            WebhookEvent::create([
                'reference' => $reference,
                'event' => $event,
                'processed_at' => Carbon::now(),
            ]);
        }

        switch ($event) {
            case 'charge.success':
                $this->handleChargeSuccess($data);
                break;
            case 'subscription.create':
                $this->handleSubscriptionCreate($data);
                break;
            case 'subscription.disable':
                $this->handleSubscriptionDisable($data);
                break;
            case 'invoice.payment_failed':
                $this->handlePaymentFailed($data);
                break;
            case 'invoice.create':
                $this->handleInvoiceCreate($data);
                break;
        }

        return response()->json(['success' => true]);
    }

    /**
     * Handle the charge.success event.
     *
     * @param  array  $data
     * @return void
     */
    private function handleChargeSuccess($data)
    {
        Log::info('Processing charge.success event', ['data' => $data]);

        if (!isset($data['reference'])) {
            Log::warning('charge.success missing reference');
            return;
        }

        // Try to find subscription by reference first
        $subscription = Subscription::where('paystack_reference', $data['reference'])->first();
        
        // If not found, try by subscription_id in metadata
        if (!$subscription && isset($data['metadata']['subscription_id'])) {
            $subscription = Subscription::find($data['metadata']['subscription_id']);
        }

        // If still not found, try by customer code and active subscription
        if (!$subscription && isset($data['customer']['customer_code'])) {
            $subscription = Subscription::where('paystack_customer_code', $data['customer']['customer_code'])
                ->where('status', '!=', 'canceled')
                ->latest()
                ->first();
        }

        if (!$subscription) {
            Log::warning('Subscription not found for charge.success', ['reference' => $data['reference']]);
            return;
        }

        // Save authorization code if present
        if (isset($data['authorization']['authorization_code'])) {
            $subscription->update([
                'paystack_authorization_code' => $data['authorization']['authorization_code'],
            ]);
        }

        // Handle new subscription activation
        if ($subscription->status === 'pending') {
            // Load plan relationship if not already loaded
            if (!$subscription->relationLoaded('plan')) {
                $subscription->load('plan');
            }
            
            // Use plan's billing_interval (in days) instead of hardcoded month
            $billingInterval = $subscription->plan->billing_interval ?? 30; // Default to 30 days if not set
            $endDate = Carbon::now()->addDays($billingInterval);
            
            $subscription->update([
                'status' => 'active',
                'started_at' => Carbon::now(),
                'ends_at' => $endDate,
                'next_billing_date' => $endDate,
                'paystack_customer_code' => $data['customer']['customer_code'] ?? $subscription->paystack_customer_code,
                'failed_payment_attempts' => 0, // Reset on successful payment
            ]);

            // Send confirmation email
            try {
                Mail::to($subscription->user->email)->send(new \App\Mail\SubscriptionConfirmation(
                    $subscription->user,
                    $subscription->plan,
                    $subscription
                ));
                Log::info('Confirmation email sent', ['user_id' => $subscription->user->id]);
            } catch (\Exception $e) {
                Log::error('Failed to send confirmation email', ['error' => $e->getMessage()]);
            }
        } 
        // Handle subscription renewal
        else if ($subscription->status === 'active') {
            // Load plan relationship if not already loaded
            if (!$subscription->relationLoaded('plan')) {
                $subscription->load('plan');
            }
            
            // Extend subscription using plan's billing_interval (in days) instead of hardcoded month
            $billingInterval = $subscription->plan->billing_interval ?? 30; // Default to 30 days if not set
            $newEndDate = $subscription->ends_at 
                ? $subscription->ends_at->copy()->addDays($billingInterval) 
                : Carbon::now()->addDays($billingInterval);
            
            $subscription->update([
                'ends_at' => $newEndDate,
                'next_billing_date' => $newEndDate,
                'failed_payment_attempts' => 0, // Reset on successful payment
            ]);

            // Send renewal email
            try {
                Mail::to($subscription->user->email)->send(new \App\Mail\SubscriptionRenewal(
                    $subscription->user,
                    $subscription
                ));
                Log::info('Renewal email sent', ['user_id' => $subscription->user->id]);
            } catch (\Exception $e) {
                Log::error('Failed to send renewal email', ['error' => $e->getMessage()]);
            }
        }
    }

    /**
     * Handle the subscription.create event.
     *
     * @param  array  $data
     * @return void
     */
    private function handleSubscriptionCreate($data)
    {
        // Subscription is already created in SubscriptionController
        // This is just for logging/confirmation if needed
    }

    /**
     * Handle the subscription.disable event.
     *
     * @param  array  $data
     * @return void
     */
    private function handleSubscriptionDisable($data)
    {
        Log::info('Processing subscription.disable event', ['data' => $data]);

        if (!isset($data['subscription_code'])) {
            Log::warning('subscription.disable missing subscription_code');
            return;
        }

        $subscription = Subscription::where(
            'paystack_subscription_code',
            $data['subscription_code']
        )->first();

        if ($subscription) {
            $subscription->cancel('Disabled by Paystack webhook');
            Log::info('Subscription cancelled via webhook', ['subscription_id' => $subscription->id]);

            // Send cancellation email
            try {
                Mail::to($subscription->user->email)->send(new \App\Mail\SubscriptionCancelled(
                    $subscription->user,
                    $subscription
                ));
                Log::info('Cancellation email sent', ['user_id' => $subscription->user->id]);
            } catch (\Exception $e) {
                Log::error('Failed to send cancellation email', ['error' => $e->getMessage()]);
            }
        } else {
            Log::warning('Subscription not found for webhook', ['code' => $data['subscription_code']]);
        }
    }

    /**
     * Handle the invoice.payment_failed event.
     *
     * @param  array  $data
     * @return void
     */
    private function handlePaymentFailed($data)
    {
        Log::info('Processing payment_failed event', ['data' => $data]);

        // Try to find subscription by subscription_code or customer_code
        $subscription = null;
        
        if (isset($data['subscription']['subscription_code'])) {
            $subscription = Subscription::where('paystack_subscription_code', $data['subscription']['subscription_code'])->first();
        }
        
        if (!$subscription && isset($data['customer']['customer_code'])) {
            $subscription = Subscription::where('paystack_customer_code', $data['customer']['customer_code'])
                ->where('status', 'active')
                ->latest()
                ->first();
        }
        
        if (!$subscription && isset($data['metadata']['subscription_id'])) {
            $subscription = Subscription::find($data['metadata']['subscription_id']);
        }

        if (!$subscription) {
            Log::warning('Subscription not found for payment_failed', ['data' => $data]);
            return;
        }

        // Increment failed attempts
        $subscription->increment('failed_payment_attempts');
        $subscription->update(['last_retry_at' => Carbon::now()]);
        
        Log::info('Subscription failed attempts incremented', [
            'subscription_id' => $subscription->id,
            'failed_attempts' => $subscription->fresh()->failed_payment_attempts,
        ]);

        // Mark subscription as expired if too many failures (3 attempts)
        if ($subscription->fresh()->failed_payment_attempts >= 3) {
            $subscription->markAsExpired();
            Log::warning('Subscription marked as expired due to payment failures', ['subscription_id' => $subscription->id]);
        }

        // Send failed payment notification email
        try {
            Mail::to($subscription->user->email)->send(new \App\Mail\PaymentFailed(
                $subscription->user,
                $subscription
            ));
            Log::info('Payment failed notification sent', ['user_id' => $subscription->user->id]);
        } catch (\Exception $e) {
            Log::error('Failed to send payment failed email', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Handle the invoice.create event (for tracking upcoming renewals).
     *
     * @param  array  $data
     * @return void
     */
    private function handleInvoiceCreate($data)
    {
        Log::info('Processing invoice.create event', ['data' => $data]);
        
        // This event is mainly for logging - the actual payment will trigger charge.success or invoice.payment_failed
    }
}
