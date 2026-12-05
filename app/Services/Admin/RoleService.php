<?php

namespace App\Services\Admin;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleService
{
    public function getRoles()
    {
        return Role::all();
    }

    public function createRole(array $data): Role
    {
        return DB::transaction(function () use ($data) {
            $guardName = 'web';

            $role = Role::create([
                'name'       => $data['name'],
                'guard_name' => $guardName,
            ]);

            $permissions = Permission::whereIn('id', $data['permissions'])
                ->where('guard_name', $guardName)
                ->orderBy('name', 'asc')
                ->get();

            $role->syncPermissions($permissions);

            return $role;
        });
    }

    public function updateRole(Role $role, array $data): Role
    {
        return DB::transaction(function () use ($role, $data) {
            $role->update([
                'name' => $data['name'],
            ]);

            if (array_key_exists('permissions', $data)) {
                $permissionIds = collect($data['permissions'])
                    ->map(fn($item) => is_array($item) ? ($item['id'] ?? null) : (is_object($item) ? ($item->id ?? null) : $item))
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                $permissions = Permission::whereIn('id', $permissionIds)->get();
                $role->syncPermissions($permissions);
            }

            return $role->fresh('permissions');
        });
    }

    public function deleteRole(Role $role): bool
    {
        return DB::transaction(function () use ($role) {
            return $role->delete();
        });
    }
}
