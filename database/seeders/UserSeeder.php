<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        // // Brain testers
        // $brainTesters = [
        //     ['email' => 'brain1@testorg.local', 'name' => 'Brain Tester 1'],
        //     ['email' => 'brain2@testorg.local', 'name' => 'Brain Tester 2'],
        // ];

        // foreach ($brainTesters as $brainTester) {
        //     $user = User::create([
        //         'email' => $brainTester['email'],
        //         'name' => $brainTester['name'],
        //         'password' => Hash::make('password123'),
        //     ]);
        //     $user->assignRole('brain_tester');
        // }

        // // Regular testers
        // for ($i = 1; $i <= 8; $i++) {
        //     $user = User::create([
        //         'email' => "tester{$i}@testorg.local",
        //         'name' => "tester {$i}",
        //         'password' => Hash::make('password123'),
        //     ]);
        //     $user->assignRole('tester');
        // }
        $user = User::create([
            'email' => 'admin@admin.com',
            'name' => 'Admin User',
            'password' => Hash::make('admin123'),
        ]);
        $user->assignRole('admin');
    }
}