<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TriageRecordsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('triage_records')->insert([
            [
                'game_version_id' => 1,
                'brain_tester_id' => null,  // Added as null
                'triage_status' => 'pending',
                'claimed_at' => null,       // Added as null
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'game_version_id' => 2,
                'brain_tester_id' => null,  // Added as null
                'triage_status' => 'pending',
                'claimed_at' => null,       // Added as null
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'game_version_id' => 3,
                'brain_tester_id' => 2,     // Value present
                'triage_status' => 'claimed',
                'claimed_at' => $now,       // Value present
                'created_at' => $now,
                'updated_at' => $now,
            ],

            [
                'game_version_id' => 4,
                'brain_tester_id' => null,  // Added as null
                'triage_status' => 'pending',
                'claimed_at' => null,       // Added as null
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
