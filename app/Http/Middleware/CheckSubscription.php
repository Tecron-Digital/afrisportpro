<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // Check if user has expired subscription
        $expiredSubscription = $user->subscriptions()
            ->where('status', 'expired')
            ->latest()
            ->first();
            
        if ($expiredSubscription) {
            return redirect()->route('subscription.expired');
        }
        
        if (!$user->hasActiveSubscription()) {
            return redirect()->route('subscription.plans')->with('error', 'You need an active subscription to access this content.');
        }

        return $next($request);
    }
}
