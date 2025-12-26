<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MatchGame;
use App\Models\Team;

class MatchSeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();
        $leagues = \App\Models\League::all();

        if ($leagues->isEmpty() || $teams->count() < 2) return;

        foreach ($teams as $teamA) {
            foreach ($teams as $teamB) {
                if ($teamA->id !== $teamB->id) {
                    $league = $leagues->random();
                    MatchGame::create([
                        'home_team_id' => $teamA->id,
                        'away_team_id' => $teamB->id,
                        'league_id' => $league->id,
                        'start_date_time' => now()->addDays(rand(1, 100)),
                        'home_team_score' => rand(0, 5),
                        'away_team_score' => rand(0, 5),
                        'meta_data' => json_encode(['weather' => 'sunny', 'attendance' => rand(1000, 5000)]),
                        'referee' => 'Referee ' . rand(1, 10),
                        'venue' => 'Stadium ' . rand(1, 5),
                        'status' => 'scheduled',
                        'duration' => 90,
                    ]);
                }
            }
        }
    }
}
