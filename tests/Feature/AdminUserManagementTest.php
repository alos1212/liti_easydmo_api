<?php

namespace Tests\Feature;

use App\Models\Dmo;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_user_assigned_to_a_dmo(): void
    {
        $adminRole = $this->createRoleWithPermissions('admin', ['users.create']);
        Role::query()->create(['name' => 'manager', 'description' => 'Manager role.']);
        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole->id);
        $dmo = Dmo::factory()->create(['name' => 'DMO Magdalena']);

        Sanctum::actingAs($admin, ['users.create']);

        $this->postJson('/api/admin-users', [
            'name' => 'Ana Torres',
            'username' => 'anatorres',
            'email' => 'ana@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'roles' => ['manager'],
            'dmo_id' => $dmo->id,
        ])->assertCreated()
            ->assertJsonPath('data.username', 'anatorres')
            ->assertJsonPath('data.roles.0', 'manager')
            ->assertJsonPath('data.dmo.name', 'DMO Magdalena');

        $this->assertDatabaseHas('users', [
            'email' => 'ana@example.com',
            'dmo_id' => $dmo->id,
        ]);
    }

    public function test_admin_can_update_a_user_and_change_the_assigned_dmo(): void
    {
        $adminRole = $this->createRoleWithPermissions('admin', ['users.update']);
        $managerRole = Role::query()->create(['name' => 'manager', 'description' => 'Manager role.']);
        $supportRole = Role::query()->create(['name' => 'support', 'description' => 'Support role.']);
        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole->id);
        $firstDmo = Dmo::factory()->create(['name' => 'DMO Centro']);
        $secondDmo = Dmo::factory()->create(['name' => 'DMO Norte']);
        $user = User::factory()->create([
            'username' => 'usuario-centro',
            'dmo_id' => $firstDmo->id,
        ]);
        $user->roles()->attach($managerRole->id);

        Sanctum::actingAs($admin, ['users.update']);

        $this->putJson('/api/admin-users/'.$user->id, [
            'name' => 'Usuario Actualizado',
            'username' => $user->username,
            'email' => $user->email,
            'roles' => ['support'],
            'dmo_id' => $secondDmo->id,
        ])->assertOk()
            ->assertJsonPath('data.name', 'Usuario Actualizado')
            ->assertJsonPath('data.roles.0', 'support')
            ->assertJsonPath('data.dmo.name', 'DMO Norte');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Usuario Actualizado',
            'dmo_id' => $secondDmo->id,
        ]);
    }

    /**
     * @param  array<string>  $permissionNames
     */
    private function createRoleWithPermissions(string $roleName, array $permissionNames): Role
    {
        $role = Role::query()->create([
            'name' => $roleName,
            'description' => 'Role for admin user tests.',
        ]);

        foreach ($permissionNames as $permissionName) {
            Permission::query()->firstOrCreate([
                'name' => $permissionName,
            ], [
                'description' => $permissionName,
            ]);
        }

        $role->syncPermissions($permissionNames);

        return $role;
    }
}
