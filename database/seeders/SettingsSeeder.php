<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Initialize default exchange rate (1500 NGN per USD)
        Setting::set('usd_to_ngn_rate', '1500.00');
        
        // Enable automatic updates by default
        Setting::set('auto_update_exchange_rate', '1');
    }
}
