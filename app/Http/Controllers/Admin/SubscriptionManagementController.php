<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SubscriptionManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    /**
     * Show subscriptions list
     */
    public function index()
    {
        $subscriptions = Subscription::with('user', 'plan')
            ->latest()
            ->paginate(20);
        
        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    /**
     * Show subscription details
     */
    public function show(Subscription $subscription)
    {
        $subscription->load('user', 'plan');
        return view('admin.subscriptions.show', compact('subscription'));
    }

    /**
     * Disable subscription manually
     */
    public function disable(Request $request, Subscription $subscription)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $subscription->cancel($request->input('reason', 'Disabled by admin'));

        return redirect()->route('admin.subscriptions.show', $subscription)
            ->with('success', 'Subscription disabled successfully.');
    }

    /**
     * Extend subscription
     */
    public function extend(Request $request, Subscription $subscription)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:365',
        ]);

        // Use copy() to avoid mutating the original Carbon instance
        $newEndDate = $subscription->ends_at 
            ? $subscription->ends_at->copy()->addDays($request->days)
            : Carbon::now()->addDays($request->days);
        
        $subscription->update([
            'ends_at' => $newEndDate,
            'next_billing_date' => $newEndDate,
        ]);

        return redirect()->route('admin.subscriptions.show', $subscription)
            ->with('success', 'Subscription extended successfully.');
    }

    /**
     * Reactivate subscription
     */
    public function reactivate(Subscription $subscription)
    {
        if ($subscription->status === 'expired' || $subscription->status === 'canceled') {
            // Load plan relationship if not already loaded
            $subscription->load('plan');
            
            // Use plan's billing_interval (in days) instead of hardcoded month
            $billingInterval = $subscription->plan->billing_interval ?? 30; // Default to 30 days if not set
            $endDate = Carbon::now()->addDays($billingInterval);
            
            $subscription->update([
                'status' => 'active',
                'ends_at' => $endDate,
                'next_billing_date' => $endDate,
                'canceled_at' => null,
                'cancellation_reason' => null,
            ]);

            return redirect()->route('admin.subscriptions.show', $subscription)
                ->with('success', 'Subscription reactivated successfully.');
        }

        return redirect()->route('admin.subscriptions.show', $subscription)
            ->with('error', 'Subscription cannot be reactivated.');
    }

    /**
     * Dashboard with metrics
     */
    public function dashboard()
    {
        $activeSubscriptions = Subscription::where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('ends_at')->orWhere('ends_at', '>', now());
            })
            ->count();

        $totalSubscriptions = Subscription::count();
        // Note: Invoice model not implemented, using subscription data instead
        $totalRevenue = 0; // Placeholder - can be calculated from subscription plans if needed
        $monthlyRevenue = 0; // Placeholder - can be calculated from subscription plans if needed
        $recentInvoices = collect(); // Empty collection since Invoice model doesn't exist
        $expiredSubscriptions = Subscription::where('status', 'expired')->count();
        $canceledSubscriptions = Subscription::where('status', 'canceled')->count();

        return view('admin.subscriptions.dashboard', compact(
            'activeSubscriptions',
            'totalSubscriptions',
            'totalRevenue',
            'monthlyRevenue',
            'recentInvoices',
            'expiredSubscriptions',
            'canceledSubscriptions'
        ));
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:disable,reactivate',
            'subscription_ids' => 'required|array|min:1',
            'subscription_ids.*' => 'exists:subscriptions,id',
        ]);

        $subscriptions = Subscription::whereIn('id', $request->subscription_ids)->get();

        foreach ($subscriptions as $subscription) {
            if ($request->action === 'disable') {
                $subscription->cancel('Disabled by admin bulk action');
            } elseif ($request->action === 'reactivate') {
                if ($subscription->status === 'expired' || $subscription->status === 'canceled') {
                    // Load plan relationship if not already loaded
                    $subscription->load('plan');
                    
                    // Use plan's billing_interval (in days) instead of hardcoded month
                    $billingInterval = $subscription->plan->billing_interval ?? 30; // Default to 30 days if not set
                    $endDate = Carbon::now()->addDays($billingInterval);
                    
                    $subscription->update([
                        'status' => 'active',
                        'ends_at' => $endDate,
                        'next_billing_date' => $endDate,
                    ]);
                }
            }
        }

        return redirect()->route('admin.subscriptions.index')
            ->with('success', "Bulk action '{$request->action}' completed on " . count($subscriptions) . " subscriptions.");
    }
}
