<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Log;

class CurrencyConverter
{
    /**
     * Get USD to NGN exchange rate from Settings
     * 
     * @return float
     */
    public static function getUsdToNgnRate(): float
    {
        $rate = Setting::get('usd_to_ngn_rate', 1500.00);
        
        // Ensure rate is valid
        if (!is_numeric($rate) || $rate <= 0) {
            Log::warning('Invalid exchange rate in settings, using default', ['rate' => $rate]);
            return 1500.00;
        }
        
        return (float) $rate;
    }

    /**
     * Convert USD amount to NGN
     * 
     * @param float $usdAmount
     * @return int Amount in kobo (NGN * 100)
     */
    public static function convertUsdToNgnKobo(float $usdAmount): int
    {
        $rate = self::getUsdToNgnRate();
        
        // Convert USD to NGN, then to kobo (multiply by 100)
        $ngnAmount = $usdAmount * $rate;
        return (int) round($ngnAmount * 100);
    }

    /**
     * Convert USD amount to NGN (for display)
     * 
     * @param float $usdAmount
     * @return float
     */
    public static function convertUsdToNgn(float $usdAmount): float
    {
        $rate = self::getUsdToNgnRate();
        return round($usdAmount * $rate, 2);
    }
}

