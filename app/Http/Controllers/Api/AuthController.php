<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'device_name' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        Role::query()->firstOrCreate(
            ['name' => 'user'],
            ['description' => 'Standard API access.'],
        );

        $user->syncRoles(['user']);

        return $this->authenticatedResponse($user, $validated['device_name'] ?? 'api-token', 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'login' => ['nullable', 'string', 'required_without_all:email,username,user'],
            'email' => ['nullable', 'string', 'email', 'required_without_all:login,username,user'],
            'username' => ['nullable', 'string', 'max:50', 'required_without_all:login,email,user'],
            'user' => ['nullable', 'string', 'max:50', 'required_without_all:login,email,username'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ]);

        $loginValue = $validated['login']
            ?? $validated['email']
            ?? $validated['username']
            ?? $validated['user'];

        $user = User::query()
            ->where('email', $loginValue)
            ->orWhere('username', $loginValue)
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return new JsonResponse([
                'message' => 'The provided credentials are incorrect.',
            ], 422);
        }

        return $this->authenticatedResponse($user, $validated['device_name'] ?? 'api-token');
    }

    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return new JsonResponse([
            'data' => [
                'user' => $this->serializeUser($user),
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return new JsonResponse([
            'message' => 'Logged out successfully.',
        ]);
    }

    public function logoutAll(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return new JsonResponse([
            'message' => 'Logged out from all devices successfully.',
        ]);
    }

    private function authenticatedResponse(User $user, string $deviceName, int $status = 200): JsonResponse
    {
        $token = $user->createToken($deviceName, $this->tokenAbilities($user))->plainTextToken;

        return new JsonResponse([
            'message' => 'Authenticated successfully.',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => $this->serializeUser($user),
            ],
        ], $status);
    }

    private function serializeUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'roles' => $user->roles()->pluck('name')->all(),
            'permissions' => $user->permissionNames(),
        ];
    }

    /**
     * @return array<string>
     */
    private function tokenAbilities(User $user): array
    {
        $permissions = $user->permissionNames();

        if ($user->hasAnyRole(['admin'])) {
            return ['*'];
        }

        return $permissions === [] ? ['authenticated'] : $permissions;
    }
}
