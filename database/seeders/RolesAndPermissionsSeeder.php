<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// use Spatie\Permission\Contracts\Permission;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Brain tester
            //manage-triage
            //manage-queue
            //manage-tester-storage
            //delete_game
        //Tester
            //show-tester-storage
            //manage-test-record
            //delete_game
        //developer
            //add-manage_game
            //delete_game
            //update_game
        //player
            //show_games

        //Braintester
        // Permission::create(['name' => 'manage_triage', 'guard_name' => 'api']);
        // Permission::create(['name' => 'manage_queue', 'guard_name' => 'api']);
        // Permission::create(['name' => 'manage-tester-storage', 'guard_name' => 'api']);

        // //Tester
        // Permission::create(['name' => 'show-tester-storage', 'guard_name' => 'api']);
        // Permission::create(['name' => 'manage_test_recorde', 'guard_name' => 'api']);

        // //developer
        // Permission::create(['name' => 'manage_game', 'guard_name' => 'api']);
        
        // Permission::create(['name' => 'show_games', 'guard_name' => 'api']);
        // Permission::create(['name' => 'delete_game', 'guard_name' => 'api']);
        // Permission::create(['name' => 'update_game', 'guard_name' => 'api']);


        // $brainTester = Role::create(['name' => 'brain_tester', 'guard_name' => 'api']);
        // $brainTester->givePermissionTo(['manage_triage', 'manage_queue', 'manage-tester-storage','delete_game']);
        // $tester = Role::create(['name' => 'tester', 'guard_name' => 'api']);
        // $tester->givePermissionTo(['show-tester-storage', 'manage_test_recorde','delete_game']);
        // $developer = Role::create(['name' => 'developer', 'guard_name' => 'api']);
        // $developer->givePermissionTo(['manage_game','delete_game','update_game']);
        // $player = Role::create(['name' => 'player', 'guard_name' => 'api']);
        // $player->givePermissionTo(['show_games']);

        // Permission::create(['name' => 'manage_users', 'guard_name' => 'api']);
        // Permission::create(['name' => 'manage_queue', 'guard_name' => 'api']);
        // Permission::create(['name' => 'manage-tester-storage', 'guard_name' => 'api']);
        Permission::create(['name' => 'manage-coupons', 'guard_name' => 'api']);

        $admin = Role::create(['name' => 'admin', 'guard_name' => 'api']);
        $admin->givePermissionTo(['manage_users', 'manage_queue', 'manage-tester-storage','delete_game','manage-coupons']);

        // $brainTester = Role::where('name', 'brain_tester')->first();
        // $brainTester->givePermissionTo(['delete_game']);
        // $tester = Role::where('name', 'tester')->first();
        // $tester->givePermissionTo(['delete_game']);
        // $developer = Role::where('name', 'developer')->first();
        // $developer->givePermissionTo(['delete_game','update_game']);
    }
}
