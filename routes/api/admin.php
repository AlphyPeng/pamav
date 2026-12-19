<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'active', 'throttle:api'])->prefix('admin')->group(function () {
    /*
    |--------------------------------------------------------------------------
    | User
    |--------------------------------------------------------------------------
    */
    Route::get('/users', [UserController::class, 'index'])->middleware('permission:users.view');
    Route::get('/users/roles', [UserController::class, 'roles'])->middleware('permission:users.view');
    Route::get('/users/{user}', [UserController::class, 'show'])->middleware('permission:users.view');
    Route::post('/users', [UserController::class, 'store'])->middleware('permission:users.create');
    Route::patch('/users/{user}', [UserController::class, 'update'])->middleware('permission:users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('permission:users.delete');

    /*
    |--------------------------------------------------------------------------
    | Role
    |--------------------------------------------------------------------------
    */
    Route::get('/roles', [RoleController::class, 'index'])->middleware('permission:roles-permissions.view');
    Route::get('/roles/permissions', [RoleController::class, 'permissions'])->middleware('permission:roles-permissions.view');
    Route::get('/roles/{role}', [RoleController::class, 'show'])->middleware('permission:roles-permissions.view');
    Route::post('/roles', [RoleController::class, 'store'])->middleware('permission:roles-permissions.create');
    Route::patch('/roles/{role}', [RoleController::class, 'update'])->middleware('permission:roles-permissions.update');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->middleware('permission:roles-permissions.delete');

    /*
    |--------------------------------------------------------------------------
    | Permission
    |--------------------------------------------------------------------------
    */
    Route::get('/permissions', [PermissionController::class, 'index'])->middleware('permission:roles-permissions.view');
    Route::get('/permissions/{permission}', [PermissionController::class, 'show'])->middleware('permission:roles-permissions.view');
    Route::post('/permissions', [PermissionController::class, 'store'])->middleware('permission:roles-permissions.create');
    Route::patch('/permissions/{permission}', [PermissionController::class, 'update'])->middleware('permission:roles-permissions.update');
    Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])->middleware('permission:roles-permissions.delete');
});
