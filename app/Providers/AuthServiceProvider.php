<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        'App\Models\Subscription' => 'App\Policies\SubscriptionPolicy',
    ];

    /**
     * The guard mappings for the application.
     *
     * @var array<string, array<string, string>>
     */
    protected $guards = [
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        //
    }
}
