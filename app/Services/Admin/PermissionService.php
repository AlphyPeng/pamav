<?php

namespace App\Services\Admin;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\DB;

class PermissionService
{
    public function getPermissions()
    {
        return Permission::all();
    }

    public function createPermission(array $data): Permission
    {
        return DB::transaction(function () use ($data) {
            $permission = Permission::create([
                'name'       => $data['name'],
                'guard_name' => $data['guard_name'] ?? 'web',
            ]);

            // Clear the Spatie permission cache
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            return $permission;
        });
    }

    public function updatePermission(Permission $permission, array $data): Permission
    {
        return DB::transaction(function () use ($permission, $data) {
            $permission->update([
                'name'       => $data['name'],
                'guard_name' => $data['guard_name'] ?? $permission->guard_name,
            ]);

            // Clear the Spatie permission cache
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            return $permission->fresh();
        });
    }

    public function deletePermission(Permission $permission): bool
    {
        return DB::transaction(function () use ($permission) {
            return $permission->delete();
        });
    }
}
