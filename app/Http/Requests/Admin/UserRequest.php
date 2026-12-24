<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Validates both creating and updating a user. Authorization is handled by
 * App\Policies\UserPolicy in the controller.
 */
class UserRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower($this->input('email'))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $target = $this->target();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($target)],
            'password' => [$target ? 'nullable' : 'required', 'string', Password::defaults(), 'confirmed'],
            'role' => ['required', 'string', Rule::in($this->allowedRoles())],
            'is_active' => ['boolean', Rule::when($this->editsSelf(), 'accepted')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'role.in' => __('You are not allowed to assign this role.'),
            'is_active.accepted' => __('You cannot deactivate your own account.'),
        ];
    }

    /**
     * Validated attributes that belong to the users table.
     *
     * @return array<string, mixed>
     */
    public function userAttributes(): array
    {
        $attributes = Arr::except($this->validated(), 'role');

        return blank($attributes['password'] ?? null)
            ? Arr::except($attributes, 'password')
            : $attributes;
    }

    /**
     * Users cannot change their own role, so at least one super admin remains.
     *
     * @return list<string>
     */
    private function allowedRoles(): array
    {
        return $this->editsSelf()
            ? array_values($this->user()->getRoleNames()->all())
            : $this->user()->assignableRoles();
    }

    private function editsSelf(): bool
    {
        return $this->user()->is($this->target());
    }

    private function target(): ?User
    {
        $target = $this->route('user');

        return $target instanceof User ? $target : null;
    }
}
