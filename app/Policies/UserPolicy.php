<?php

namespace App\Policies;

use App\Enums\PermissionName;
use App\Models\User;

/**
 * Super admins also go through these rules, their permission checks simply
 * always pass (see the Gate::before callback in AppServiceProvider).
 */
class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can(PermissionName::UserView->value);
    }

    public function create(User $actor): bool
    {
        return $actor->can(PermissionName::UserCreate->value);
    }

    public function update(User $actor, User $target): bool
    {
        return $actor->can(PermissionName::UserEdit->value)
            && $this->outranks($actor, $target);
    }

    public function delete(User $actor, User $target): bool
    {
        return $actor->can(PermissionName::UserDelete->value)
            && ! $actor->is($target)
            && ! $target->isSuperAdmin()
            && $this->outranks($actor, $target);
    }

    /**
     * Users can only manage accounts that do not have more access than them.
     */
    private function outranks(User $actor, User $target): bool
    {
        if ($actor->isSuperAdmin()) {
            return true;
        }

        return ! $target->isSuperAdmin()
            && $actor->holdsPermissions($target->getAllPermissions()->pluck('name'));
    }
}
