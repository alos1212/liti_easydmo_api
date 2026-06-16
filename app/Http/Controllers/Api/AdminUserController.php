<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminUserController extends Controller
{
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'data' => User::query()
                ->with(['roles:id,name', 'dmo.continent:id,name', 'dmo.country:id,name', 'dmo.state:id,name', 'dmo.city:id,name'])
                ->orderBy('name')
                ->get()
                ->map(fn (User $user): array => $this->serializeUser($user))
                ->all(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);

        $user = User::query()->create([
            'name' => trim((string) $validated['name']),
            'username' => trim((string) $validated['username']),
            'email' => trim((string) $validated['email']),
            'dmo_id' => $validated['dmo_id'] ?? null,
            'password' => $validated['password'],
        ]);

        $user->syncRoles($validated['roles']);

        return new JsonResponse([
            'message' => 'User created successfully.',
            'data' => $this->serializeUser($user->fresh(['roles:id,name', 'dmo'])),
        ], 201);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $this->validatePayload($request, $user);

        $attributes = [
            'name' => trim((string) $validated['name']),
            'username' => trim((string) $validated['username']),
            'email' => trim((string) $validated['email']),
            'dmo_id' => $validated['dmo_id'] ?? null,
        ];

        if (isset($validated['password']) && is_string($validated['password']) && trim($validated['password']) !== '') {
            $attributes['password'] = $validated['password'];
        }

        $user->fill($attributes)->save();
        $user->syncRoles($validated['roles']);

        return new JsonResponse([
            'message' => 'User updated successfully.',
            'data' => $this->serializeUser($user->fresh(['roles:id,name', 'dmo'])),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, ?User $user = null): array
    {
        $passwordRules = $user
            ? ['nullable', 'confirmed', Password::defaults()]
            : ['required', 'confirmed', Password::defaults()];

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user),
            ],
            'password' => $passwordRules,
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['required', 'string', 'exists:roles,name'],
            'dmo_id' => ['nullable', 'integer', 'exists:dmos,id'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeUser(User $user): array
    {
        $user->loadMissing(['roles:id,name', 'dmo.continent:id,name', 'dmo.country:id,name', 'dmo.state:id,name', 'dmo.city:id,name']);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'roles' => $user->roles->pluck('name')->values()->all(),
            'permissions' => $user->permissionNames(),
            'dmo' => $user->dmo ? $user->dmo->toApiArray() : null,
        ];
    }
}
