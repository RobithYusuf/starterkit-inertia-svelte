<?php

namespace App\Http\Requests\Admin;

use App\Enums\RoleName;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $role = $this->route('role');
        $isProtected = $role instanceof Role && RoleName::isProtected($role->name);

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\pL\pN][\pL\pN _-]*$/u',
                Rule::unique(Role::class)->ignore($role),
                Rule::when($isProtected, fn (): array => [Rule::in([$role->name])]),
            ],
            'permissions' => ['array'],
            'permissions.*' => ['string', Rule::in(Permission::pluck('name'))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.regex' => __('The role name may only contain letters, numbers, spaces, dashes and underscores.'),
            'name.in' => __('System roles cannot be renamed.'),
        ];
    }
}
