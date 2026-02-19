<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $userRole    = Role::firstOrCreate(['name' => 'user']);

        $manager = User::factory()->create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
        ]);

        $manager->assignRole($managerRole);

        $user = User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
        ]);

        $user->assignRole($userRole);

        User::factory(10)->create()->each(function ($user) use ($managerRole, $userRole) {

            if (rand(0, 1)) {
                $user->assignRole($managerRole);
            } else {
                $user->assignRole($userRole);
            }

        });
    }
}
