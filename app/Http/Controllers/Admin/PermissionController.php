<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePermissionRequest;
use App\Http\Requests\Admin\UpdatePermissionRequest;
use App\Services\Admin\PermissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Throwable;

class PermissionController extends Controller
{
    public function __construct(protected PermissionService $permissionService) {}

    public function index(): JsonResponse
    {
        $permissions = $this->permissionService->getPermissions();

        return response()->json($permissions);
    }

    public function store(StorePermissionRequest $request)
    {
        try {
            $permission = $this->permissionService->createPermission($request->validated());

            return response()->json([
                'status'  => 'success',
                'message' => 'Permission created successfully.',
                'data'    => $permission,
            ], 201);
        } catch (Throwable $e) {
            Log::error($e);

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to create permission.'
            ], 500);
        }
    }

    public function show(Permission $permission): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $permission
        ]);
    }

    public function update(UpdatePermissionRequest $request, Permission $permission): JsonResponse
    {
        try {
            $this->permissionService->updatePermission($permission, $request->validated());

            return response()->json([
                'status'  => 'success',
                'message' => 'Permission updated successfully.'
            ], 200);
        } catch (Throwable $e) {
            Log::error($e);

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to update permission.'
            ], 500);
        }
    }

    public function destroy(Permission $permission)
    {
        try {
            $protected = [
                'users.view',
                'users.create',
                'users.update',
                'users.delete',
                'roles-permissions.view',
                'roles-permissions.create',
                'roles-permissions.update',
                'roles-permissions.delete',
            ];

            if (in_array($permission->name, $protected, true)) {
                return response()->json(['message' => 'Core permission cannot be deleted.'], 403);
            }

            $this->permissionService->deletePermission($permission);

            return response()->json([
                'status'  => 'success',
                'message' => 'Permission deleted successfully.'
            ], 200);
        } catch (Throwable $e) {
            Log::error($e);

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to delete permission.'
            ], 500);
        }
    }
}
