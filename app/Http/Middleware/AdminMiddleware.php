<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return $next($request);
        }

        Auth::logout(); // Log out non-admin users
        return redirect()->route('admin.login')->withErrors(['error' => 'Access denied.']);
    }
}
