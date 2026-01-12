<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Category;
use App\Models\Platform;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
    
        $this->call([
            // PlatformSeeder::class,
            // GameVersionSeeder::class,
            RolesAndPermissionsSeeder::class,
            UserSeeder::class
            // CategorySeeder::class
        ]);
    }
}
