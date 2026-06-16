<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
        ]);

        $adminUser = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'System Admin',
                'username' => 'admin',
                'password' => 'admin',
            ],
        );

        $adminUser->syncRoles(['admin']);

        Role::query()
            ->where('name', 'admin')
            ->firstOrFail()
            ->syncPermissions(Permission::query()->pluck('name')->all());

        User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'username' => 'testuser',
                'password' => 'password',
            ],
        )->syncRoles(['user']);

        Role::query()->where('name', 'user')->firstOrFail()->syncPermissions([]);
    }
}
