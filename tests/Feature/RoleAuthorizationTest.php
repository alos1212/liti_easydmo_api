<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_user_cannot_access_roles_endpoint(): void
    {
        $userRole = Role::query()->create(['name' => 'user', 'description' => 'Standard API access.']);
        $user = User::factory()->create();
        $user->roles()->attach($userRole->id);

        Sanctum::actingAs($user, ['user']);

        $this->getJson('/api/roles')
            ->assertForbidden()
            ->assertJsonPath('message', 'Forbidden. Insufficient permissions.');
    }

    public function test_admin_user_can_create_new_roles(): void
    {
        $adminRole = $this->createRoleWithPermissions('admin', ['roles.create']);

        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole->id);

        Sanctum::actingAs($admin, ['roles.create']);

        $this->postJson('/api/roles', [
            'name' => 'manager',
            'description' => 'Can manage business-level data.',
        ])->assertCreated()
            ->assertJsonPath('data.name', 'manager');

        $this->assertDatabaseHas('roles', ['name' => 'manager']);
    }

    public function test_role_permissions_can_be_synced(): void
    {
        $adminRole = $this->createRoleWithPermissions('admin', ['roles.permissions.update']);
        $managerRole = Role::query()->create(['name' => 'manager', 'description' => 'Manager role.']);
        $targetPermission = Permission::query()->create([
            'name' => 'users.roles.update',
            'description' => 'Assign roles to users.',
        ]);

        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole->id);

        Sanctum::actingAs($admin, ['roles.permissions.update']);

        $this->putJson('/api/roles/'.$managerRole->id.'/permissions', [
            'permissions' => ['users.roles.update'],
        ])->assertOk()
            ->assertJsonPath('data.role', 'manager')
            ->assertJsonPath('data.permissions.0', 'users.roles.update');

        $this->assertDatabaseHas('permission_role', [
            'role_id' => $managerRole->id,
            'permission_id' => $targetPermission->id,
        ]);
    }

    public function test_new_roles_start_without_permissions_until_assigned(): void
    {
        $adminRole = $this->createRoleWithPermissions('admin', ['roles.create']);
        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole->id);

        Sanctum::actingAs($admin, ['roles.create']);

        $this->postJson('/api/roles', [
            'name' => 'support',
            'description' => 'Support role.',
        ])->assertCreated()
            ->assertJsonPath('data.permissions', []);
    }

    public function test_admin_role_without_permissions_is_not_a_bypass(): void
    {
        $adminRole = Role::query()->create(['name' => 'admin', 'description' => 'Full access to the API.']);
        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole->id);

        Sanctum::actingAs($admin, ['*']);

        $this->getJson('/api/roles')
            ->assertForbidden()
            ->assertJsonPath('message', 'Forbidden. Insufficient permissions.');
    }

    /**
     * @param  array<string>  $permissionNames
     */
    private function createRoleWithPermissions(string $roleName, array $permissionNames): Role
    {
        $role = Role::query()->create([
            'name' => $roleName,
            'description' => 'Role for permission tests.',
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
