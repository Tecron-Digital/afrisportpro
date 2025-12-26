<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use App\Models\Subscription;
use App\Services\CurrencyConverter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show subscription plans.
     *
     * @return \Illuminate\View\View
     */
    public function showPlans()
    {
        $plans = SubscriptionPlan::where('is_active', true)->get();
        $userSubscription = auth()->user()->activeSubscription();

        return view('subscription.plans', compact('plans', 'userSubscription'));
    }

    /**
     * Show billing page with subscription history.
     *
     * @return \Illuminate\View\View
     */
    public function billing()
    {
        $user = auth()->user();
        $subscriptions = $user->subscriptions()->orderBy('created_at', 'desc')->paginate(10);
        
        // Get expired subscription (most recent expired one) - only if user has subscriptions
        $expiredSubscription = null;
        if ($user->subscriptions()->exists()) {
            $expiredSubscription = $user->subscriptions()
                ->where(function($query) {
                    $query->where('status', 'expired')
                          ->orWhere(function($q) {
                              $q->whereNotNull('ends_at')
                                ->where('ends_at', '<=', now())
                                ->where('status', '!=', 'canceled');
                          });
                })
                ->orderBy('ends_at', 'desc')
                ->first();
        }

        return view('subscription.billing', compact('subscriptions', 'expiredSubscription'));
    }

    /**
     * Initiate a new subscription.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
        ]);

        // Validate Paystack credentials are configured
        if (!config('services.paystack.secret_key') || !config('services.paystack.public_key')) {
            return redirect()->route('subscription.plans')->with('error', 'Payment system is not configured. Please contact support.');
        }

        $user = auth()->user();
        $plan = SubscriptionPlan::findOrFail($request->plan_id);

        // Check if user already has active subscription (allow renewal if expired)
        if ($user->hasActiveSubscription()) {
            return redirect()->route('subscription.billing')->with('error', 'You already have an active subscription.');
        }

        try {
            // Wrap in transaction to ensure data consistency
            return DB::transaction(function () use ($user, $plan) {
                // Cancel or delete any existing pending subscriptions to avoid constraint violation
                $existingPending = Subscription::where('user_id', $user->id)
                    ->where('status', 'pending')
                    ->get();
                
                foreach ($existingPending as $pending) {
                    // Delete pending subscriptions (they haven't been paid for yet)
                    $pending->delete();
                    Log::info('Deleted existing pending subscription', ['subscription_id' => $pending->id]);
                }

                // Create or get Paystack customer
                $customerCode = $user->paystack_customer_code;
                
                if (!$customerCode) {
                    $customerResponse = Http::withHeaders([
                        'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
                    ])->post('https://api.paystack.co/customer', [
                        'email' => $user->email,
                        'first_name' => explode(' ', $user->name)[0] ?? $user->name,
                        'last_name' => explode(' ', $user->name)[1] ?? '',
                        'phone' => $user->phone ?? '',
                    ]);

                    if ($customerResponse->successful()) {
                        $customerData = $customerResponse->json();
                        $customerCode = $customerData['data']['customer_code'];
                        $user->update(['paystack_customer_code' => $customerCode]);
                    } else {
                        Log::error('Failed to create Paystack customer', ['response' => $customerResponse->json()]);
                        return redirect()->route('subscription.plans')->with('error', 'Failed to create customer account. Please try again.');
                    }
                }

                // Create a new subscription with a pending status
                $subscription = Subscription::create([
                    'user_id' => $user->id,
                    'subscription_plan_id' => $plan->id,
                    'status' => 'pending',
                    'paystack_customer_code' => $customerCode,
                ]);

                // Initialize payment with Paystack - request authorization for recurring billing
                try {
                    // Convert USD price to NGN (kobo) using real-time exchange rate
                    $amountInKobo = CurrencyConverter::convertUsdToNgnKobo($plan->price);
                    
                    $response = Http::withHeaders([
                        'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
                    ])->post('https://api.paystack.co/transaction/initialize', [
                        'email' => $user->email,
                        'amount' => $amountInKobo, // Amount in kobo (NGN)
                        'currency' => 'NGN', // Charge in NGN
                        'channels' => ['card'], // Restrict to card payments only
                        'callback_url' => route('subscription.callback'),
                        'metadata' => [
                            'subscription_id' => $subscription->id,
                            'plan_id' => $plan->id,
                            'customer_code' => $customerCode,
                            'usd_amount' => $plan->price, // Store original USD amount for reference
                        ],
                    ]);

                    if ($response->successful()) {
                        $data = $response->json();
                        // Store reference to update subscription status via webhook
                        $subscription->update(['paystack_reference' => $data['data']['reference']]);
                        return redirect($data['data']['authorization_url']);
                    } else {
                        Log::error('Paystack initialization failed', ['response' => $response->json()]);
                        return redirect()->route('subscription.plans')->with('error', 'Payment initialization failed. Please try again.');
                    }
                } catch (\Exception $e) {
                    Log::error('Payment initialization exception', ['error' => $e->getMessage()]);
                    return redirect()->route('subscription.plans')->with('error', 'Payment initialization failed. Please try again.');
                }
            });
        } catch (\Exception $e) {
            Log::error('Subscription creation error', ['error' => $e->getMessage()]);
            return redirect()->route('subscription.plans')->with('error', 'An error occurred. Please try again.'.$e->getMessage());
        }
    }

    /**
     * Handle the payment callback from Paystack.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function paymentCallback(Request $request)
    {
        $reference = $request->query('reference');
        
        if (!$reference) {
            return redirect()->route('subscription.plans')->with('error', 'Invalid payment reference.');
        }

        try {
            // Verify the transaction
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
            ])->get("https://api.paystack.co/transaction/verify/{$reference}");

            if ($response->successful()) {
                $data = $response->json()['data'];
                
                // Find subscription by reference
                $subscription = Subscription::where('paystack_reference', $reference)->first();
                
                if (!$subscription) {
                    return redirect()->route('subscription.plans')->with('error', 'Subscription not found.');
                }

                // Check if payment was successful
                if ($data['status'] === 'success') {
                    // Save authorization code for recurring billing
                    $authorization = $data['authorization'] ?? null;
                    $authorizationCode = $authorization['authorization_code'] ?? null;
                    
                    if ($authorizationCode) {
                        $subscription->update([
                            'paystack_authorization_code' => $authorizationCode,
                        ]);

                        // Create Paystack subscription for recurring billing
                        $plan = $subscription->plan;
                        $subscriptionResponse = Http::withHeaders([
                            'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
                        ])->post('https://api.paystack.co/subscription', [
                            'customer' => $subscription->paystack_customer_code,
                            'plan' => $plan->paystack_plan_code ?? null,
                            'authorization' => $authorizationCode,
                            'start_date' => Carbon::now()->addMonth()->toIso8601String(), // Start next month
                        ]);

                        if ($subscriptionResponse->successful()) {
                            $subData = $subscriptionResponse->json()['data'];
                            $subscription->update([
                                'paystack_subscription_code' => $subData['subscription_code'] ?? null,
                            ]);
                        }
                    }

                    // The webhook will handle the subscription activation
                    return redirect()->route('subscription.billing')->with('success', 'Payment successful! Your subscription will be activated shortly. You will be automatically billed monthly.');
                } else {
                    return redirect()->route('subscription.plans')->with('error', 'Payment was not successful. Please try again.');
                }
            } else {
                return redirect()->route('subscription.plans')->with('error', 'Unable to verify payment. Please contact support.');
            }
        } catch (\Exception $e) {
            Log::error('Payment callback error', ['error' => $e->getMessage(), 'reference' => $reference]);
            return redirect()->route('subscription.plans')->with('error', 'An error occurred while processing your payment.');
        }
    }

    /**
     * Show expired subscription page.
     *
     * @return \Illuminate\View\View
     */
    public function showExpired()
    {
        return view('subscription.expired');
    }

    /**
     * Cancel an active subscription.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cancel(Request $request)
    {
        $user = auth()->user();
        $subscription = $user->activeSubscription();

        if (!$subscription) {
            return redirect()->route('subscription.billing')->with('error', 'No active subscription found.');
        }

        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        // Disable Paystack subscription if code exists
        if ($subscription->paystack_subscription_code) {
            try {
                Http::withHeaders([
                    'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
                ])->post("https://api.paystack.co/subscription/disable", [
                    'code' => $subscription->paystack_subscription_code,
                    'token' => $subscription->paystack_subscription_code,
                ]);
            } catch (\Exception $e) {
                // Log error but continue with cancellation
                Log::warning('Failed to disable Paystack subscription', [
                    'subscription_id' => $subscription->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $subscription->cancel($request->input('reason', 'User requested cancellation'));

        return redirect()->route('subscription.billing')->with('success', 'Subscription cancelled successfully.');
    }
}
