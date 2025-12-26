<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Services\CurrencyConverter;
use App\Mail\SubscriptionRenewal;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class ProcessRecurringBilling extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscription:process-billing';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process recurring billing for active subscriptions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Processing recurring billing...');
        Log::info('Processing recurring billing at time ' . Carbon::now()->format('Y-m-d H:i:s'));

        // Find subscriptions that are due for billing (next_billing_date is today or in the past)
        $subscriptions = Subscription::with(['plan', 'user'])
            ->where('status', 'active')
            ->whereNotNull('paystack_authorization_code')
            ->whereNotNull('next_billing_date')
            ->where('next_billing_date', '<=', Carbon::now())
            ->where('failed_payment_attempts', '<', 3)
            ->get();

        $this->info("Found {$subscriptions->count()} subscriptions due for billing.");

        foreach ($subscriptions as $subscription) {
            $this->processSubscriptionBilling($subscription);
        }

        $this->info('Recurring billing processing completed.');
        return 0;
    }

    /**
     * Process billing for a single subscription.
     *
     * @param  Subscription  $subscription
     * @return void
     */
    private function processSubscriptionBilling(Subscription $subscription)
    {
        $this->info("Processing subscription ID: {$subscription->id}");

        // Validate required relationships
        if (!$subscription->relationLoaded('plan') || !$subscription->plan) {
            $this->error("Subscription {$subscription->id} has no plan. Skipping.");
            Log::error("Subscription missing plan", ['subscription_id' => $subscription->id]);
            return;
        }

        if (!$subscription->relationLoaded('user') || !$subscription->user) {
            $this->error("Subscription {$subscription->id} has no user. Skipping.");
            Log::error("Subscription missing user", ['subscription_id' => $subscription->id]);
            return;
        }

        // Skip if already processed today
        if ($subscription->last_retry_at && $subscription->last_retry_at->isToday()) {
            $this->warn("Subscription {$subscription->id} already processed today. Skipping.");
            return;
        }

        try {
            // Convert USD price to NGN (kobo) using real-time exchange rate
            $amountInKobo = CurrencyConverter::convertUsdToNgnKobo($subscription->plan->price);
            
            // Charge using the saved authorization code
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
            ])->post('https://api.paystack.co/transaction/charge_authorization', [
                'authorization_code' => $subscription->paystack_authorization_code,
                'email' => $subscription->user->email,
                'amount' => $amountInKobo, // Amount in kobo (NGN)
                'currency' => 'NGN', // Charge in NGN
                'metadata' => [
                    'subscription_id' => $subscription->id,
                    'plan_id' => $subscription->plan->id,
                    'billing_type' => 'recurring',
                    'usd_amount' => $subscription->plan->price, // Store original USD amount for reference
                ],
            ]);

            if ($response->successful()) {
                $responseData = $response->json();
                
                // Validate response structure
                if (!isset($responseData['data']) || !isset($responseData['data']['status'])) {
                    $this->handleBillingFailure($subscription, 'Invalid response structure from Paystack');
                    Log::error("Invalid Paystack response structure", [
                        'subscription_id' => $subscription->id,
                        'response' => $responseData,
                    ]);
                    return;
                }

                $data = $responseData['data'];

                if ($data['status'] === 'success') {
                    // Payment successful - extend subscription using plan's billing_interval
                    $billingInterval = $subscription->plan->billing_interval ?? 30; // Default to 30 days if not set
                    $newEndDate = $subscription->ends_at 
                        ? $subscription->ends_at->copy()->addDays($billingInterval) 
                        : Carbon::now()->addDays($billingInterval);
                    
                    $subscription->update([
                        'ends_at' => $newEndDate,
                        'next_billing_date' => $newEndDate,
                        'failed_payment_attempts' => 0,
                        'last_retry_at' => null,
                    ]);

                    // Send renewal confirmation email
                    try {
                        Mail::to($subscription->user->email)->send(new SubscriptionRenewal(
                            $subscription->user,
                            $subscription
                        ));
                        Log::info('Renewal email sent', ['user_id' => $subscription->user->id, 'subscription_id' => $subscription->id]);
                    } catch (\Exception $e) {
                        Log::error('Failed to send renewal email', [
                            'error' => $e->getMessage(),
                            'user_id' => $subscription->user->id,
                            'subscription_id' => $subscription->id,
                        ]);
                        // Don't fail the billing process if email fails
                    }

                    $this->info("✓ Subscription {$subscription->id} billed successfully. Next billing: {$newEndDate->format('Y-m-d')}");
                    Log::info("Recurring billing successful", [
                        'subscription_id' => $subscription->id,
                        'user_id' => $subscription->user_id,
                        'amount' => $amountInKobo,
                        'next_billing_date' => $newEndDate->format('Y-m-d'),
                    ]);
                } else {
                    // Payment failed
                    $gatewayResponse = $data['gateway_response'] ?? ($data['message'] ?? 'Payment failed');
                    $this->handleBillingFailure($subscription, $gatewayResponse);
                }
            } else {
                // API request failed
                $errorData = $response->json();
                $errorMessage = $errorData['message'] ?? 'API request failed';
                $this->handleBillingFailure($subscription, $errorMessage);
                Log::error("Paystack API request failed", [
                    'subscription_id' => $subscription->id,
                    'status' => $response->status(),
                    'response' => $errorData,
                ]);
            }
        } catch (\Exception $e) {
            Log::error("Error processing recurring billing", [
                'subscription_id' => $subscription->id,
                'user_id' => $subscription->user_id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $this->error("Error processing subscription {$subscription->id}: {$e->getMessage()}");
            
            // Update last_retry_at to prevent immediate retry on next run
            $subscription->update(['last_retry_at' => Carbon::now()]);
        }
    }

    /**
     * Handle billing failure.
     *
     * @param  Subscription  $subscription
     * @param  string  $reason
     * @return void
     */
    private function handleBillingFailure(Subscription $subscription, string $reason)
    {
        $subscription->increment('failed_payment_attempts');
        $subscription->update(['last_retry_at' => Carbon::now()]);

        $failedAttempts = $subscription->fresh()->failed_payment_attempts;

        $this->warn("✗ Subscription {$subscription->id} billing failed. Attempts: {$failedAttempts}/3");

        // If 3 or more failures, mark as expired
        if ($failedAttempts >= 3) {
            $subscription->markAsExpired();
            $this->error("Subscription {$subscription->id} marked as expired after 3 failed attempts.");
            Log::warning("Subscription expired due to billing failures", [
                'subscription_id' => $subscription->id,
                'user_id' => $subscription->user_id,
            ]);
        } else {
            // Schedule retry for tomorrow
            $subscription->update([
                'next_billing_date' => Carbon::tomorrow(),
            ]);
        }
    }
}

