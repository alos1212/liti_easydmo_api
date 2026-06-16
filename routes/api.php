<?php

use App\Http\Controllers\Api\AdminUserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DmoController;
use App\Http\Controllers\Api\LocationCatalogController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\RoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    });
});

Route::middleware(['auth:sanctum'])->group(function (): void {
    Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:roles.view');
    Route::post('/roles', [RoleController::class, 'store'])->middleware('permission:roles.create');
    Route::put('/users/{user}/roles', [RoleController::class, 'syncUserRoles'])->middleware('permission:users.roles.update');
    Route::put('/roles/{role}/permissions', [RoleController::class, 'syncRolePermissions'])->middleware('permission:roles.permissions.update');

    Route::get('/permissions', [PermissionController::class, 'index'])->middleware('permission:permissions.view');
    Route::post('/permissions', [PermissionController::class, 'store'])->middleware('permission:permissions.create');

    Route::get('/dmos', [DmoController::class, 'index'])->middleware('permission:dmos.view');
    Route::get('/dmos/{dmo}', [DmoController::class, 'show'])->middleware('permission:dmos.view');
    Route::post('/dmos', [DmoController::class, 'store'])->middleware('permission:dmos.create');
    Route::put('/dmos/{dmo}', [DmoController::class, 'update'])->middleware('permission:dmos.update');
    Route::post('/dmos/{dmo}', [DmoController::class, 'update'])->middleware('permission:dmos.update');
    Route::get('/location-catalog/continents', [LocationCatalogController::class, 'continents'])->middleware('permission:dmos.view');
    Route::get('/location-catalog/countries', [LocationCatalogController::class, 'countries'])->middleware('permission:dmos.view');
    Route::get('/location-catalog/states', [LocationCatalogController::class, 'states'])->middleware('permission:dmos.view');
    Route::get('/location-catalog/cities', [LocationCatalogController::class, 'cities'])->middleware('permission:dmos.view');

    Route::get('/admin-users', [AdminUserController::class, 'index'])->middleware('permission:users.view');
    Route::post('/admin-users', [AdminUserController::class, 'store'])->middleware('permission:users.create');
    Route::put('/admin-users/{user}', [AdminUserController::class, 'update'])->middleware('permission:users.update');
});
