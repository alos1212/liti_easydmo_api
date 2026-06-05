<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'roles.view', 'description' => 'View role list.'],
            ['name' => 'roles.create', 'description' => 'Create roles.'],
            ['name' => 'users.roles.update', 'description' => 'Assign roles to users.'],
            ['name' => 'roles.permissions.update', 'description' => 'Assign permissions to roles.'],
            ['name' => 'permissions.view', 'description' => 'View permission list.'],
            ['name' => 'permissions.create', 'description' => 'Create permissions.'],
        ];

        foreach ($permissions as $permission) {
            Permission::query()->updateOrCreate(
                ['name' => $permission['name']],
                ['description' => $permission['description']],
            );
        }
    }
}
