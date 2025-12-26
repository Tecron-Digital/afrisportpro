<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class SubscriptionPlanController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    /**
     * Show subscription plans management
     */
    public function index()
    {
        $plans = SubscriptionPlan::all();
        return view('admin.subscription-plans.index', compact('plans'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.subscription-plans.create');
    }

    /**
     * Store new plan
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'billing_interval' => 'required|integer|min:1',
            'paystack_plan_code' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        SubscriptionPlan::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'billing_interval' => $request->billing_interval,
            'paystack_plan_code' => $request->paystack_plan_code,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.subscription-plans.index')->with('success', 'Subscription plan created successfully.');
    }

    /**
     * Show edit form
     */
    public function edit(SubscriptionPlan $subscriptionPlan)
    {
        return view('admin.subscription-plans.edit', compact('subscriptionPlan'));
    }

    /**
     * Update plan
     */
    public function update(Request $request, SubscriptionPlan $subscriptionPlan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'billing_interval' => 'required|integer|min:1',
            'paystack_plan_code' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $subscriptionPlan->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'billing_interval' => $request->billing_interval,
            'paystack_plan_code' => $request->paystack_plan_code,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.subscription-plans.index')->with('success', 'Subscription plan updated successfully.');
    }

    /**
     * Delete plan
     */
    public function destroy(SubscriptionPlan $subscriptionPlan)
    {
        $subscriptionPlan->delete();
        return redirect()->route('admin.subscription-plans.index')->with('success', 'Subscription plan deleted successfully.');
    }
}
