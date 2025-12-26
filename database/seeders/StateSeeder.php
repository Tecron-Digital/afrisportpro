<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\State;

class StateSeeder extends Seeder
{
    public function run(): void
    {
        $states = [
            ['name' => 'Lagos', 'capital' => 'Ikeja'],
            ['name' => 'Abuja', 'capital' => 'FCT'],
            ['name' => 'Rivers', 'capital' => 'Port Harcourt'],
            ['name' => 'Oyo', 'capital' => 'Ibadan'],
            ['name' => 'Anambra', 'capital' => 'Awka'],
            ['name' => 'Delta', 'capital' => 'Asaba'],
            ['name' => 'Borno', 'capital' => 'Maiduguri'],
            ['name' => 'Benue', 'capital' => 'Makurdi'],
            ['name' => 'Enugu', 'capital' => 'Enugu'],
        ];

        foreach ($states as $state) {
            State::create($state);
        }
    }
}
