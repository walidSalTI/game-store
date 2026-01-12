<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Platform;
use Illuminate\Support\Facades\Hash;
class PlatformSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $platforms = [
            'Windows',
            'macOS',
            'Linux',
            'Web',
            'Android',
            'iOS'
        ];

        foreach ($platforms as $p) {
            Platform::firstOrCreate(['name' => $p]);
        }
    }
}
