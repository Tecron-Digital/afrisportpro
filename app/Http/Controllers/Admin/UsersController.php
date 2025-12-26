<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class UsersController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    /**
     * Display all users with billing info
     */
    public function index(Request $request)
    {
        $query = User::with('subscriptions');

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
        }

        // Filter by subscription status
        if ($request->filled('subscription')) {
            $status = $request->input('subscription');
            if ($status === 'active') {
                $query->whereHas('subscriptions', function($q) {
                    $q->where('status', 'active')
                      ->where(function($q2) {
                          $q2->whereNull('ends_at')->orWhere('ends_at', '>', now());
                      });
                });
            } elseif ($status === 'expired') {
                $query->whereHas('subscriptions', function($q) {
                    $q->where('status', 'expired')
                      ->orWhere(function($q2) {
                          $q2->whereNotNull('ends_at')->where('ends_at', '<=', now());
                      });
                });
            } elseif ($status === 'none') {
                $query->whereDoesntHave('subscriptions');
            }
        }

        $users = $query->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * View user billing details
     */
    public function billing(User $user)
    {
        $user->load(['subscriptions.plan']);
        return view('admin.users.billing', compact('user'));
    }

    /**
     * Edit user billing information
     */
    public function editBilling(User $user)
    {
        return view('admin.users.edit-billing', compact('user'));
    }

    /**
     * Update user billing information
     */
    public function updateBilling(Request $request, User $user)
    {
        $validated = $request->validate([
            'billing_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'billing_email' => 'nullable|email|max:255',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.billing', $user)
                       ->with('success', 'Billing information updated successfully');
    }

    /**
     * Show user details
     */
    public function show(User $user)
    {
        $user->load(['subscriptions']);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show form to create subscription for user
     */
    public function createSubscription(User $user)
    {
        $plans = SubscriptionPlan::where('is_active', true)->get();
        return view('admin.users.create-subscription', compact('user', 'plans'));
    }

    /**
     * Store subscription for user (manual assignment)
     */
    public function storeSubscription(Request $request, User $user)
    {
        $validated = $request->validate([
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'duration_months' => 'required|integer|min:1|max:12',
            'status' => 'required|in:active,pending',
        ]);

        $plan = SubscriptionPlan::findOrFail($validated['subscription_plan_id']);
        
        // Cancel any existing active subscriptions
        $user->subscriptions()
            ->where('status', 'active')
            ->update([
                'status' => 'canceled',
                'canceled_at' => Carbon::now(),
                'cancellation_reason' => 'Replaced by admin manual subscription',
            ]);

        // Calculate dates
        $startDate = Carbon::now();
        $endDate = $startDate->copy()->addMonths($validated['duration_months']);
        $nextBillingDate = $endDate->copy();

        // Create subscription
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'subscription_plan_id' => $plan->id,
            'status' => $validated['status'],
            'started_at' => $validated['status'] === 'active' ? $startDate : null,
            'ends_at' => $endDate,
            'next_billing_date' => $validated['status'] === 'active' ? $nextBillingDate : null,
            'paystack_customer_code' => $user->paystack_customer_code,
        ]);

        return redirect()->route('admin.users.billing', $user)
            ->with('success', "Subscription '{$plan->name}' assigned successfully to {$user->name}.");
    }

    /**
     * Cancel subscription (admin)
     */
    public function cancelSubscription(Request $request, User $user, Subscription $subscription)
    {
        // Verify subscription belongs to user
        if ($subscription->user_id !== $user->id) {
            return redirect()->route('admin.users.billing', $user)
                ->with('error', 'Subscription not found for this user.');
        }

        $subscription->update([
            'status' => 'canceled',
            'canceled_at' => Carbon::now(),
            'cancellation_reason' => 'Canceled by admin',
        ]);

        return redirect()->route('admin.users.billing', $user)
            ->with('success', 'Subscription canceled successfully.');
    }
}
