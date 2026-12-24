<?php

namespace App\Enums;

/**
 * Roles the application depends on. They cannot be renamed or deleted.
 * Additional roles can be created freely from the admin panel.
 */
enum RoleName: string
{
    case SuperAdmin = 'super-admin';
    case Admin = 'admin';
    case Member = 'member';

    /**
     * The role given to users who register themselves.
     */
    public static function default(): self
    {
        return self::Member;
    }

    public static function isProtected(string $name): bool
    {
        return self::tryFrom($name) !== null;
    }

    /**
     * Permissions the role receives when it is first seeded.
     *
     * @return list<PermissionName>
     */
    public function defaultPermissions(): array
    {
        return match ($this) {
            self::SuperAdmin => PermissionName::cases(),
            self::Admin => PermissionName::cases(),
            self::Member => [
                PermissionName::ProfileView,
                PermissionName::ProfileEdit,
                PermissionName::SessionsView,
                PermissionName::SessionsRevoke,
            ],
        };
    }
}
