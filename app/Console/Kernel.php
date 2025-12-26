<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Process recurring billing daily at 2 AM
        $schedule->command('subscription:process-billing')
            ->dailyAt('02:00')
            ->withoutOverlapping()
            ->runInBackground();
        
        // Mark expired subscriptions daily at 3 AM
        $schedule->command('subscriptions:process-expired')
            ->dailyAt('03:00')
            ->withoutOverlapping();
        
        // Check for expiring subscriptions and send reminders daily at 9 AM
        $schedule->command('subscriptions:check-expiring')
            ->dailyAt('09:00')
            ->withoutOverlapping();
        
        // Update exchange rate every 2 hours (12 times per day)
        $schedule->command('exchange-rate:update')
            ->everyTwoHours()
            ->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
