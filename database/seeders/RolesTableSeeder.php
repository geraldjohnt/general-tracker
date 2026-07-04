<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesTableSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Administrator',
                'description' => 'Has full access to the entire system.',
            ],
            [
                'name' => 'Administrator',
                'description' => 'Manages users and system settings.',
            ],
            [
                'name' => 'Manager',
                'description' => 'Manages operational data.',
            ],
            [
                'name' => 'Staff',
                'description' => 'Regular system user.',
            ],
            [
                'name' => 'Guest',
                'description' => 'Read-only access.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                [
                    'description' => $role['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}