<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;

class SettingsController extends Controller
{
    /**
     * Show the settings page
     */
    public function index()
    {
        $exchangeRate = Setting::get('usd_to_ngn_rate', '1500.00');
        $autoUpdate = Setting::get('auto_update_exchange_rate', '1');
        
        // Get last updated timestamp
        $lastUpdated = Setting::where('setting_key', 'usd_to_ngn_rate')
            ->first()
            ?->last_updated_at;
        
        return view('admin.settings', compact('exchangeRate', 'autoUpdate', 'lastUpdated'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'usd_to_ngn_rate' => 'required|numeric|min:1|max:10000',
            'auto_update_exchange_rate' => 'nullable|in:0,1',
        ]);

        Setting::set('usd_to_ngn_rate', $request->usd_to_ngn_rate);
        Setting::set('auto_update_exchange_rate', $request->auto_update_exchange_rate ?? '0');

        Log::info('Settings updated by admin', [
            'exchange_rate' => $request->usd_to_ngn_rate,
            'auto_update' => $request->auto_update_exchange_rate ?? '0',
        ]);

        return redirect()->route('admin.settings')
            ->with('success', 'Settings updated successfully!');
    }

    /**
     * Manually trigger exchange rate update
     */
    public function updateNow()
    {
        try {
            Artisan::call('exchange-rate:update');
            $output = Artisan::output();
            
            if (str_contains($output, 'successfully')) {
                return redirect()->route('admin.settings')
                    ->with('success', 'Exchange rate updated successfully!');
            } else {
                return redirect()->route('admin.settings')
                    ->with('error', 'Failed to update exchange rate. Check logs for details.');
            }
        } catch (\Exception $e) {
            Log::error('Manual exchange rate update failed', ['error' => $e->getMessage()]);
            return redirect()->route('admin.settings')
                ->with('error', 'Error updating exchange rate: ' . $e->getMessage());
        }
    }
}
