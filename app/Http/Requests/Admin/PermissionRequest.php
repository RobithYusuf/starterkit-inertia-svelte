<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z][a-z0-9_-]*\.[a-z][a-z0-9_-]*$/',
                Rule::unique(Permission::class),
            ],
            'roles' => ['array'],
            'roles.*' => ['string', Rule::in(Role::pluck('name'))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.regex' => __('The permission name must use the format module.action, for example user.view.'),
        ];
    }
}
