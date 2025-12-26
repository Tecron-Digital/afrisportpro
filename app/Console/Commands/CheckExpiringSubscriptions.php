<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Mail\SubscriptionExpiringSoon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class CheckExpiringSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:check-expiring';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Check for subscriptions expiring soon and send reminder emails';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get subscriptions expiring in 7 days
        $expiringSubscriptions = Subscription::where('status', 'active')
            ->whereBetween('ends_at', [
                Carbon::now(),
                Carbon::now()->addDays(7),
            ])
            ->get();

        $count = 0;
        foreach ($expiringSubscriptions as $subscription) {
            $daysRemaining = $subscription->daysUntilExpiry();
            
            Mail::send(new SubscriptionExpiringSoon(
                $subscription->user,
                $subscription,
                $daysRemaining
            ));
            
            $count++;
        }

        $this->info("Sent {$count} expiry reminder emails.");
    }
}
