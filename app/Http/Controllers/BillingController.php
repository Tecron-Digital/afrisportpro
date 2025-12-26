<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show user billing information
     * Redirects to subscription billing page for consistency
     */
    public function show()
    {
        return redirect()->route('subscription.billing');
    }

    /**
     * Show edit billing info form
     * Note: Billing info can be updated via profile page
     */
    public function edit()
    {
        return redirect()->route('subscription.billing');
    }

    /**
     * Update user billing information
     * Note: Use profile update route instead
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'billing_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'billing_email' => 'nullable|email|max:255',
            'country' => 'nullable|string|max:100',
        ]);

        $user->update($validated);

        return redirect()->route('subscription.billing')
            ->with('success', 'Billing information updated successfully.');
    }
}
