<?php

namespace App\Models;

use App\Enums\PermissionName;
use App\Enums\RoleName;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Laravel\Fortify\Features;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, TwoFactorAuthenticatable;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Emails are stored in lowercase, because Fortify lowercases them on login.
     *
     * @return Attribute<string, string>
     */
    protected function email(): Attribute
    {
        return Attribute::set(fn (string $value): string => Str::lower($value));
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(RoleName::SuperAdmin);
    }

    /**
     * Determine if the user may enter the admin area.
     */
    public function canAccessAdmin(): bool
    {
        return $this->can(PermissionName::DashboardAdmin->value);
    }

    /**
     * The page the user lands on after authenticating.
     */
    public function homeUrl(): string
    {
        return route($this->canAccessAdmin() ? 'admin.dashboard' : 'dashboard', absolute: false);
    }

    /**
     * Determine if every given permission is also held by this user. It keeps
     * users from granting, or taking over, more access than they already have.
     *
     * @param  Collection<int, string>  $permissions
     */
    public function holdsPermissions(Collection $permissions): bool
    {
        return $this->isSuperAdmin()
            || $permissions->diff($this->getAllPermissions()->pluck('name'))->isEmpty();
    }

    /**
     * Names of the roles this user is allowed to assign to other users.
     *
     * @return list<string>
     */
    public function assignableRoles(): array
    {
        return Role::query()
            ->with('permissions')
            ->orderBy('name')
            ->get()
            ->filter(fn (Role $role): bool => $this->isSuperAdmin() || (
                $role->name !== RoleName::SuperAdmin->value
                && $this->holdsPermissions($role->permissions->pluck('name'))
            ))
            ->pluck('name')
            ->values()
            ->all();
    }

    /**
     * Only send the verification email when the feature is enabled.
     */
    public function sendEmailVerificationNotification(): void
    {
        if (Features::enabled(Features::emailVerification())) {
            parent::sendEmailVerificationNotification();
        }
    }
}
