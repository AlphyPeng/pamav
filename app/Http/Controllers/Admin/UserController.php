<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Services\Admin\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use Throwable;

class UserController extends Controller
{
    public function __construct(protected UserService $userService) {}

    public function index(Request $request): JsonResponse
    {
        $perPage = $request->integer('per_page', 10);

        $filters = $request->only(['search', 'role', 'status']);

        $users = $this->userService->getPaginatedUsers($filters, $perPage);

        return response()->json($users);
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        try {
            $this->userService->createUsers($request->validated());

            return response()->json([
                'status'  => 'success',
                'message' => 'User created successfully.'
            ], 201);
        } catch (Throwable $e) {
            Log::error($e);

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to create user.'
            ], 500);
        }
    }

    public function show(User $user): JsonResponse
    {
        if ($user->id === Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action.'
            ], 403);
        }

        $user->load('roles:id,name');

        return response()->json([
            'success' => true,
            'data'    => $user
        ]);
    }

    public function roles(): JsonResponse
    {
        return response()->json(
            Role::select('id', 'name')
                ->orderBy('name')
                ->get()
        );
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        try {
            if ($user->id === Auth::id() && $request->filled('role_id')) {
                return response()->json(['message' => 'You cannot change your own role.'], 403);
            }

            $this->userService->updateUser($user, $request->validated());

            return response()->json([
                'status'  => 'success',
                'message' => 'User updated successfully.'
            ], 200);
        } catch (Throwable $e) {
            Log::error($e);

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to update user.'
            ], 500);
        }
    }

    public function destroy(User $user): JsonResponse
    {
        try {
            if ($user->id === Auth::id()) {
                return response()->json(['message' => 'You cannot delete your own account.'], 403);
            }

            $this->userService->deleteUser($user);

            return response()->json([
                'status'  => 'success',
                'message' => 'User deleted successfully.'
            ], 200);
        } catch (Throwable $e) {
            Log::error($e);

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to delete user.'
            ], 500);
        }
    }
}
