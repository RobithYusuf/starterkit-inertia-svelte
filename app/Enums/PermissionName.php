<?php

namespace App\Enums;

/**
 * Permissions checked by the application code. They cannot be deleted from the
 * admin panel. Names follow the "module.action" format.
 */
enum PermissionName: string
{
    case DashboardAdmin = 'dashboard.admin';

    case UserView = 'user.view';
    case UserCreate = 'user.create';
    case UserEdit = 'user.edit';
    case UserDelete = 'user.delete';

    case ProfileView = 'profile.view';
    case ProfileEdit = 'profile.edit';

    case SessionsView = 'sessions.view';
    case SessionsRevoke = 'sessions.revoke';

    public static function isProtected(string $name): bool
    {
        return self::tryFrom($name) !== null;
    }
}
