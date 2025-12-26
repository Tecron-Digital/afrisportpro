<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Subscription;

class SubscriptionPolicy
{
    /**
     * Determine if the user can view any subscriptions (admin only)
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can view a subscription
     */
    public function view(User $user, Subscription $subscription): bool
    {
        return $user->role === 'admin' || $user->id === $subscription->user_id;
    }

    /**
     * Determine if the user can update a subscription (admin only)
     */
    public function update(User $user, Subscription $subscription): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can delete a subscription (admin only)
     */
    public function delete(User $user, Subscription $subscription): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can extend a subscription (admin only)
     */
    public function extend(User $user, Subscription $subscription): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can reactivate a subscription (admin only)
     */
    public function reactivate(User $user, Subscription $subscription): bool
    {
        return $user->role === 'admin';
    }
}
