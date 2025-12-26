<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\League;

class LeagueSeeder extends Seeder
{
    public function run(): void
    {
        $leagues = [
            ['name' => 'Premier League', 'description' => 'Top-tier English football league', 'state_id' => 1],
            ['name' => 'La Liga', 'description' => 'Top-tier Spanish football league', 'state_id' => 2],
            ['name' => 'Serie A', 'description' => 'Top-tier Italian football league', 'state_id' => 3],
            ['name' => 'Bundesliga', 'description' => 'Top-tier German football league', 'state_id' => 4],
            ['name' => 'Ligue 1', 'description' => 'Top-tier French football league', 'state_id' => 5],
        ];

        foreach ($leagues as $league) {
            League::create($league);
        }
    }
}
