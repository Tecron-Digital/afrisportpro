<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubscriptionPlan;

class SubscriptionPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Basic Monthly Plan - ₦5,000/month
        SubscriptionPlan::firstOrCreate(
            ['name' => 'Basic Monthly'],
            [
                'description' => 'Access to live match streams and basic highlights',
                'price' => 5000,
                'billing_interval' => 1,
                'paystack_plan_code' => 'PLN_basic_monthly',
                'is_active' => true,
            ]
        );


    }
}
