<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('games')->insert([
            [
                'title' => 'PUBG',
                'developer_id' => 1,
                'slug' => 'pubg',
                'image' => 'games/pubg.jpg',
                'short_description' => 'Shooter game with battle royale.',
                'long_description' => 'Fly, fight, and collect in the Star Rift — an indie shooter with procedurally generated levels.',
                'category_id' => 6,
                'status' => 'uploaded',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'FIFA',
                'developer_id' => 1,
                'slug' => 'fifa',
                'image' => 'games/Fifa.jpg',
                'short_description' => 'Esport soccer game.',
                'long_description' => 'Competitive football simulator, better than PES.',
                'category_id' => 6,
                'status' => 'uploaded',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'FORTNITE',
                'developer_id' => 1,
                'slug' => 'fortnite',
                'image' => 'games/Fortnite.jpg',
                'short_description' => 'Battle royale game with building mechanics.',
                'long_description' => 'Fight, build, and survive in Fortnite — a battle royale experience with creative sandbox elements.',
                'category_id' => 6,
                'status' => 'uploaded',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'title' => 'CUPHEAD',
                'developer_id' => 1,
                'slug' => 'cuphead',
                'image' => 'games/Cuphead.jpg',
                'short_description' => 'Challenging cartoon-style platformer.',
                'long_description' => 'Cuphead is a classic run-and-gun action game heavily focused on boss battles inspired by 1930s cartoons.',
                'category_id' => 2,
                'status' => 'uploaded',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
