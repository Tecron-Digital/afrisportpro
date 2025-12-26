<?php

namespace App\Console\Commands;

use App\Models\Setting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UpdateExchangeRate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exchange-rate:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update USD to NGN exchange rate from API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Check if automatic updates are enabled
        $autoUpdateEnabled = Setting::get('auto_update_exchange_rate', '1');
        
        if ($autoUpdateEnabled !== '1') {
            $this->info('Automatic exchange rate updates are disabled.');
            return 0;
        }

        $this->info('Fetching exchange rate from API...');

        try {
            // Try to fetch from exchangerate-api.com
            $response = Http::timeout(10)->get('https://api.exchangerate-api.com/v4/latest/USD');
            
            if ($response->successful()) {
                $data = $response->json();
                $rate = $data['rates']['NGN'] ?? null;
                
                if ($rate && is_numeric($rate) && $rate > 0) {
                    $oldRate = (float) Setting::get('usd_to_ngn_rate', 1500.00);
                    $newRate = (float) $rate;
                    
                    // Calculate percentage change
                    $percentChange = abs((($newRate - $oldRate) / $oldRate) * 100);
                    
                    // Update the rate
                    Setting::set('usd_to_ngn_rate', (string) $rate);
                    
                    $this->info("Exchange rate updated successfully: {$rate} NGN per USD");
                    Log::info('Exchange rate updated', [
                        'old_rate' => $oldRate,
                        'new_rate' => $newRate,
                        'percent_change' => round($percentChange, 2)
                    ]);
                    
                    // Send email notification if change is significant (>5%)
                    if ($percentChange > 5) {
                        $this->notifySignificantChange($oldRate, $newRate, $percentChange);
                    }
                    
                    return 0;
                }
            }
            
            $this->error('Failed to fetch valid exchange rate from API');
            Log::warning('Exchange rate update failed - invalid response');
            return 1;
            
        } catch (\Exception $e) {
            $this->error('Error updating exchange rate: ' . $e->getMessage());
            Log::error('Exchange rate update error', ['error' => $e->getMessage()]);
            return 1;
        }
    }

    /**
     * Send email notification for significant rate changes
     */
    private function notifySignificantChange(float $oldRate, float $newRate, float $percentChange)
    {
        try {
            // Get admin email (first admin user)
            $admin = \App\Models\User::where('admin', true)->first();
            
            if ($admin && $admin->email) {
                $direction = $newRate > $oldRate ? 'increased' : 'decreased';
                
                Mail::raw(
                    "Exchange Rate Alert\n\n" .
                    "The USD to NGN exchange rate has {$direction} significantly.\n\n" .
                    "Previous Rate: {$oldRate} NGN\n" .
                    "New Rate: {$newRate} NGN\n" .
                    "Change: " . round($percentChange, 2) . "%\n\n" .
                    "Please review the rate in the admin settings panel.",
                    function ($message) use ($admin) {
                        $message->to($admin->email)
                            ->subject('Exchange Rate Change Alert - AfriSportPro');
                    }
                );
                
                $this->info("Email notification sent to admin");
                Log::info('Exchange rate change notification sent', [
                    'admin_email' => $admin->email,
                    'percent_change' => $percentChange
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to send exchange rate notification', [
                'error' => $e->getMessage()
            ]);
        }
    }
}
