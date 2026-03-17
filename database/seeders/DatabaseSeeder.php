<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Super Admin', 'password' => 'Password@123']
        );
        $superAdmin->syncRoles(['super_admin']);

        $manager = User::updateOrCreate(
            ['email' => 'manager@example.com'],
            ['name' => 'Manager User', 'password' => 'Password@123']
        );
        $manager->syncRoles(['manager']);

        $member = User::updateOrCreate(
            ['email' => 'member@example.com'],
            ['name' => 'Member User', 'password' => 'Password@123']
        );
        $member->syncRoles(['member']);
    }
}
