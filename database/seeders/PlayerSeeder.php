<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Player;
use App\Models\Team;

class PlayerSeeder extends Seeder
{
    public function run(): void
    {
        $manchesterUnitedPlayers = [
            ['first_name' => 'David', 'middle_name' => null, 'last_name' => 'de Gea', 'position' => 'Goalkeeper', 'age' => 32],
            ['first_name' => 'Harry', 'middle_name' => null, 'last_name' => 'Maguire', 'position' => 'Defender', 'age' => 30],
            ['first_name' => 'Raphaël', 'middle_name' => null, 'last_name' => 'Varane', 'position' => 'Defender', 'age' => 29],
            ['first_name' => 'Luke', 'middle_name' => null, 'last_name' => 'Shaw', 'position' => 'Defender', 'age' => 27],
            ['first_name' => 'Bruno', 'middle_name' => null, 'last_name' => 'Fernandes', 'position' => 'Midfielder', 'age' => 28],
            ['first_name' => 'Casemiro', 'middle_name' => null, 'last_name' => '', 'position' => 'Midfielder', 'age' => 31],
            ['first_name' => 'Christian', 'middle_name' => null, 'last_name' => 'Eriksen', 'position' => 'Midfielder', 'age' => 31],
            ['first_name' => 'Marcus', 'middle_name' => null, 'last_name' => 'Rashford', 'position' => 'Forward', 'age' => 25],
            ['first_name' => 'Jadon', 'middle_name' => null, 'last_name' => 'Sancho', 'position' => 'Forward', 'age' => 23],
            ['first_name' => 'Anthony', 'middle_name' => null, 'last_name' => 'Martial', 'position' => 'Forward', 'age' => 27],
        ];

        $manchesterUnited = Team::where('name', 'Manchester United')->first();

        if ($manchesterUnited) {
            foreach ($manchesterUnitedPlayers as $player) {
                Player::create([
                    'first_name' => $player['first_name'],
                    'middle_name' => $player['middle_name'],
                    'last_name' => $player['last_name'],
                    'position' => $player['position'],
                    'age' => $player['age'],
                    'team_id' => $manchesterUnited->id,
                ]);
            }
        }
    }
}
