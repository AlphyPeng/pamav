<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use App\Services\Admin\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Throwable;

class RoleController extends Controller
{
    public function __construct(protected RoleService $roleService) {}

    public function index(): JsonResponse
    {
        $roles = $this->roleService->getRoles();

        return response()->json($roles);
    }

    public function permissions()
    {
        return response()->json(
            Permission::select('id', 'name')
                ->orderBy('name')
                ->get()
        );
    }

    public function store(StoreRoleRequest $request): JsonResponse
    {
        try {
            $role = $this->roleService->createRole($request->validated());

            return response()->json([
                'status'  => 'success',
                'message' => 'Role created successfully.',
                'data'    => $role,
            ], 201);
        } catch (Throwable $e) {
            Log::error($e);

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to create role.'
            ], 500);
        }
    }

    public function show(Role $role): JsonResponse
    {
        $role->load('permissions');

        return response()->json([
            'success' => true,
            'data'    => $role
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role): JsonResponse
    {
        try {
            $this->roleService->updateRole($role, $request->validated());

            return response()->json([
                'status'  => 'success',
                'message' => 'Role updated successfully.'
            ], 200);
        } catch (Throwable $e) {
            Log::error($e);

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to update role.'
            ], 500);
        }
    }

    public function destroy(Role $role)
    {
        try {
            if ($role->name === 'admin') {
                return response()->json(['message' => 'The admin role cannot be deleted.'], 403);
            }

            $this->roleService->deleteRole($role);

            return response()->json([
                'status'  => 'success',
                'message' => 'Role deleted successfully.'
            ], 200);
        } catch (Throwable $e) {
            Log::error($e);

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to delete role.'
            ], 500);
        }
    }
}
