<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Illuminate\Console\Command;
use Carbon\Carbon;

class ProcessExpiredSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:process-expired';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Mark subscriptions as expired if their end date has passed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get all active subscriptions that have passed their end date
        // IMPORTANT: Only expire subscriptions that have a valid ends_at date in the past
        // Exclude NULL ends_at values (which should be treated as never-expiring)
        $expiredCount = Subscription::where('status', 'active')
            ->whereNotNull('ends_at') // Only process subscriptions with an end date
            ->where('ends_at', '<=', Carbon::now())
            ->update(['status' => 'expired']);

        $this->info("Marked {$expiredCount} subscriptions as expired.");
        
        // Log for debugging
        if ($expiredCount > 0) {
            \Log::info("ProcessExpiredSubscriptions: Marked {$expiredCount} subscriptions as expired", [
                'timestamp' => Carbon::now()->toDateTimeString(),
            ]);
        }
    }
}
