<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostCategoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('post_categories')->insert([
            ['name' => 'Highlights', 'description' => 'Key moments and summaries of sports events.'],
            ['name' => 'Reviews', 'description' => 'In-depth reviews of players, matches, and tournaments.'],
            ['name' => 'Other Sports', 'description' => 'Coverage of less mainstream sports in Africa.'],
        ]);
    }
}
