<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('posts')->insert([
            [
                'title' => 'AFCON 2023 Highlights',
                'slug' => Str::slug('AFCON 2023 Highlights'),
                'content' => 'Catch up on the most exciting moments from the African Cup of Nations 2023...',
                'author' => 'John Doe',
                'status' => 'published',
                'tags' => 'AFCON,Highlights',
                'category_id' => 1,

                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Top 5 African Footballers of 2023',
                'slug' => Str::slug('Top 5 African Footballers of 2023'),
                'content' => 'A review of the top-performing African football players this year...',
                'author' => 'Jane Smith',
                'status' => 'published',
                'tags' => 'Football,Reviews',
                'category_id' => 2,

                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'The Rise of Basketball in Africa',
                'slug' => Str::slug('The Rise of Basketball in Africa'),
                'content' => 'Exploring how basketball is gaining popularity across the continent...',
                'author' => 'Alice Johnson',
                'status' => 'draft',
                'tags' => 'Basketball,Trends',
                'category_id' => 3,

                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
