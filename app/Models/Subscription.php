<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subscription_plan_id',
        'paystack_subscription_code',
        'paystack_customer_code',
        'paystack_authorization_code',
        'paystack_reference',
        'status',
        'started_at',
        'ends_at',
        'next_billing_date',
        'canceled_at',
        'cancellation_reason',
        'failed_payment_attempts',
        'last_retry_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ends_at' => 'datetime',
        'next_billing_date' => 'datetime',
        'canceled_at' => 'datetime',
        'last_retry_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }


    /**
     * Check if subscription is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active' && 
               ($this->ends_at === null || $this->ends_at->isFuture());
    }

    /**
     * Check if subscription is expired
     */
    public function isExpired(): bool
    {
        return $this->status === 'expired' || 
               ($this->ends_at && $this->ends_at->isPast());
    }

    /**
     * Mark as active
     */
    public function markAsActive()
    {
        $this->update([
            'status' => 'active',
            'started_at' => Carbon::now(),
            'failed_payment_attempts' => 0,
        ]);
    }

    /**
     * Mark as expired
     */
    public function markAsExpired()
    {
        $this->update([
            'status' => 'expired',
            'ends_at' => Carbon::now(),
        ]);
    }

    /**
     * Cancel subscription
     */
    public function cancel($reason = null)
    {
        $this->update([
            'status' => 'canceled',
            'canceled_at' => Carbon::now(),
            'cancellation_reason' => $reason,
        ]);
    }

    /**
     * Increment failed payment attempts
     */
    public function incrementFailedAttempts()
    {
        $this->increment('failed_payment_attempts');
    }

    /**
     * Reset failed payment attempts
     */
    public function resetFailedAttempts()
    {
        $this->update(['failed_payment_attempts' => 0]);
    }

    /**
     * Get days until expiry
     */
    public function daysUntilExpiry(): ?int
    {
        if (!$this->ends_at) {
            return null;
        }
        return (int) $this->ends_at->diffInDays(Carbon::now());
    }
}
