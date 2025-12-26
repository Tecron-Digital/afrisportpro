<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;
use App\Models\League;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $teams = [
            'Premier League' => ['Manchester United', 'Liverpool', 'Chelsea', 'Arsenal', 'Manchester City'],
            'La Liga' => ['Real Madrid', 'Barcelona', 'Atletico Madrid', 'Sevilla', 'Valencia'],
            'Serie A' => ['Juventus', 'AC Milan', 'Inter Milan', 'Napoli', 'Roma'],
            'Bundesliga' => ['Bayern Munich', 'Borussia Dortmund', 'RB Leipzig', 'Bayer Leverkusen', 'Wolfsburg'],
            'Ligue 1' => ['Paris Saint-Germain', 'Lyon', 'Marseille', 'Monaco', 'Lille'],
        ];

        foreach ($teams as $leagueName => $teamNames) {
            $league = League::where('name', $leagueName)->first();

            foreach ($teamNames as $teamName) {
                Team::create([
                    'name' => $teamName,
                    'league_id' => $league->id,
                    'coach' => 'John Doe', // Add this line
                    'logo' => null, // Placeholder for logo
                ]);
            }
        }
    }
}
