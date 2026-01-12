<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GameVersionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('game_versions')->insert([
            [
                'game_id' => 1,
                'version_string' => '1.0.0',
                'file_path' => 'games/pubg/setup_v1.0.0.exe',
                'file_size_bytes' => 1500000000,
                'platform_id' => 1,
                'auto_check_status' => 'ok',
                'auto_check_report' => json_encode([
                    'note' => 'Seeded dummy file — auto checks bypassed in seeder.'
                ]),
                'uploaded_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'game_id' => 2,
                'version_string' => '1.0.0',
                'file_path' => 'games/fifa/setup_v1.0.0.exe',
                'file_size_bytes' => 2500000000,
                'platform_id' => 2,
                'auto_check_status' => 'ok',
                'auto_check_report' => json_encode([
                    'note' => 'Seeded dummy file — auto checks bypassed in seeder.'
                ]),
                'uploaded_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'game_id' => 3,
                'version_string' => '1.0.0',
                'file_path' => 'games/fortnite/setup_v1.0.0.exe',
                'file_size_bytes' => 3500000000,
                'platform_id' => 3,
                'auto_check_status' => 'ok',
                'auto_check_report' => json_encode([
                    'note' => 'Seeded dummy file — auto checks bypassed in seeder.'
                ]),
                'uploaded_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'game_id' => 4,
                'version_string' => '1.0.0',
                'file_path' => 'games/cuphead/setup_v1.0.0.exe',
                'file_size_bytes' => 4500000000,
                'platform_id' => 4,
                'auto_check_status' => 'ok',
                'auto_check_report' => json_encode([
                    'note' => 'Seeded dummy file — auto checks bypassed in seeder.'
                ]),
                'uploaded_by' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
