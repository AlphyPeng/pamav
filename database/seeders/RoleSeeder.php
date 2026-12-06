<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $guard = 'web';

        $adminRole = Role::firstOrCreate([
            'name'       => 'admin',
            'guard_name' => $guard
        ]);

        $permissions = Permission::where('guard_name', $guard)
            ->whereIn('name', [
                'users.view',
                'users.create',
                'users.update',
                'users.delete',
                'roles-permissions.view',
                'roles-permissions.create',
                'roles-permissions.update',
                'roles-permissions.delete',
            ])
            ->get();

        $adminRole->syncPermissions($permissions);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
