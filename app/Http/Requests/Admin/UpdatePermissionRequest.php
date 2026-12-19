<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePermissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('roles-permissions.update') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $permission = $this->route('permission') ?? $this->route('id');
        $permissionId = is_object($permission) ? $permission->id : $permission;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-z0-9 ._-]+$/',
                Rule::unique('permissions', 'name')
                    ->where(function ($query) {
                        return $query->where('guard_name', $this->input('guard_name', 'web'));
                    })
                    ->ignore($permissionId),
            ],
            'guard_name' => ['nullable', 'string', 'in:web,api'],
        ];
    }
}
