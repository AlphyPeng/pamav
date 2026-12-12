<?php

namespace App\Services\Admin;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class UserService
{
    public function getPaginatedUsers(array $filters, int $perPage): LengthAwarePaginator
    {
        $search = $filters['search'] ?? null;
        $role   = $filters['role'] ?? null;
        $status = $filters['status'] ?? null;

        return User::query()
            ->select([
                'id',
                'employee_id',
                'first_name',
                'last_name',
                'email',
                'status',
                'avatar',
                'created_at',
                'updated_at'
            ])
            ->with('roles:name')
            // SEARCH
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('employee_id', 'like', $search . '%')
                        ->orWhere('first_name', 'like', $search . '%')
                        ->orWhere('middle_name', 'like', $search . '%')
                        ->orWhere('last_name', 'like', $search . '%')
                        ->orWhere('email', 'like', $search . '%');
                });
            })
            // STATUS FILTER
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($role, function ($query) use ($role) {
                $query->whereHas('roles', fn($q) => $q->where('roles.name', $role));
            })
            ->where('id', '!=', Auth::id())
            ->latest('created_at')
            ->paginate($perPage);
    }

    public function createUser(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $avatarPath = null;

            if (isset($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
                $avatarPath = Storage::disk('public')->putFile('avatars', $data['avatar']);
            }

            $user = User::create([
                'employee_id'    => $data['employee_id'],
                'first_name'     => $data['first_name'],
                'middle_name'    => $data['middle_name'] ?? null,
                'last_name'      => $data['last_name'],
                'email'          => $data['email'],
                'contact_number' => '+63' . $data['contact_number'],
                'street'         => $data['street'] ?? null,
                'barangay'       => $data['barangay'] ?? null,
                'city'           => $data['city'] ?? null,
                'province'       => $data['province'] ?? null,
                'zip'            => $data['zip'] ?? null,
                'password'       => Hash::make($data['password']),
                'avatar'         => $avatarPath ?? null
            ]);

            // Assigning of Role
            if (!empty($data['role_id'])) {
                $role = Role::where('id', $data['role_id'])
                    ->where('guard_name', 'web')
                    ->firstOrFail();

                $user->assignRole($role);
            }

            return $user->load('roles');
        });
    }

    public function updateUser(User $user, array $data): User
    {
        $oldAvatar = $user->avatar;
        $newAvatarPath = null;
        $removeAvatar = filter_var($data['remove_avatar'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if (isset($data['avatar']) && $data['avatar'] instanceof UploadedFile) {
            $newAvatarPath = Storage::disk('public')->putFile('avatars', $data['avatar']);

            $removeAvatar = false;
        }

        try {
            $updatedUser = DB::transaction(function () use ($user, $data, $newAvatarPath, $removeAvatar) {
                $updateData = $this->prepareUserData($data, $newAvatarPath, $removeAvatar);
                $user->update($updateData);

                if (array_key_exists('role_id', $data)) {
                    $this->syncUserRole($user, $data['role_id']);
                }

                return $user->fresh('roles');
            });

            if (($newAvatarPath || $removeAvatar) && $oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }

            return $updatedUser;
        } catch (\Throwable $e) {
            if ($newAvatarPath) {
                Storage::disk('public')->delete($newAvatarPath);
            }

            throw $e;
        }
    }

    private function prepareUserData(array $data, ?string $newAvatarPath, bool $removeAvatar = false): array
    {
        $fields = [
            'employee_id',
            'first_name',
            'middle_name',
            'last_name',
            'email',
            'street',
            'barangay',
            'city',
            'province',
            'zip',
        ];

        $updateData = Arr::only($data, $fields);

        if ($newAvatarPath) {
            $updateData['avatar'] = $newAvatarPath;
        } else if ($removeAvatar) {
            $updateData['avatar'] = null;
        }

        if (!empty($data['contact_number'])) {
            $cleanNumber = preg_replace('/^(\+63|0)/', '', $data['contact_number']);
            $updateData['contact_number'] = '+63' . $cleanNumber;
        }

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        return $updateData;
    }

    private function syncUserRole(User $user, mixed $roleId): void
    {
        if (empty($roleId)) {
            $user->syncRoles([]);
            return;
        }

        $role = Role::where('id', $roleId)
            ->where('guard_name', 'web')
            ->firstOrFail();

        $user->syncRoles([$role->name]);
    }

    public function deleteUser(User $user): bool
    {
        return DB::transaction(function () use ($user) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            return $user->delete();
        });
    }
}
