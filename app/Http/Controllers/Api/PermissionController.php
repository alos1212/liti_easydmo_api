<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index(): JsonResponse
    {
        return new JsonResponse([
            'data' => Permission::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', 'alpha_dash', 'unique:permissions,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $permission = Permission::query()->create($validated);

        return new JsonResponse([
            'message' => 'Permission created successfully.',
            'data' => $permission,
        ], 201);
    }
}
