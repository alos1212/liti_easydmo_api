<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'data' => Role::query()
                ->with('permissions:id,name,description')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:roles,name'],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['required', 'string', 'exists:permissions,name'],
        ]);

        $role = Role::query()->create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        if (isset($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        }

        return new JsonResponse([
            'message' => 'Role created successfully.',
            'data' => $role->load('permissions:id,name,description'),
        ], 201);
    }

    public function syncUserRoles(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['required', 'string', 'exists:roles,name'],
        ]);

        $user->syncRoles($validated['roles']);

        return new JsonResponse([
            'message' => 'User roles updated successfully.',
            'data' => [
                'user_id' => $user->id,
                'roles' => $user->roles()->pluck('name')->all(),
                'permissions' => $user->permissionNames(),
            ],
        ]);
    }

    public function syncRolePermissions(Request $request, Role $role): JsonResponse
    {
        $validated = $request->validate([
            'permissions' => ['required', 'array'],
            'permissions.*' => ['required', 'string', 'exists:permissions,name'],
        ]);

        $role->syncPermissions($validated['permissions']);

        return new JsonResponse([
            'message' => 'Role permissions updated successfully.',
            'data' => [
                'role' => $role->name,
                'permissions' => $role->permissions()->pluck('name')->all(),
            ],
        ]);
    }
}
