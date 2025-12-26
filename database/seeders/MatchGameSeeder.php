<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatchGameSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('match_games')->insert([
            'home_team_id' => 1,
            'away_team_id' => 2,
            'league_id' => 1,
            'home_team_score' => 0,
            'away_team_score' => 0,
            'start_date_time' => now(),
            'meta_data' => json_encode(['referee' => 'John Doe', 'stadium' => 'National Stadium']),
            'referee' => 'John Doe',
            'venue' => 'National Stadium',
            'status' => 'scheduled',
            'duration' => 90,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
