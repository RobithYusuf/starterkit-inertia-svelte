import { page } from '@inertiajs/svelte';

// These helpers only decide what to show. The server checks every request again.

export const currentUser = () => page.props.auth?.user ?? null;

/** Check a permission, for example can('user.create'). Super admins always pass. */
export function can(permission) {
    const user = currentUser();

    return user !== null && (user.is_super_admin || user.permissions.includes(permission));
}

export const hasRole = (...roles) => roles.some((role) => currentUser()?.roles.includes(role));

export const isSuperAdmin = () => currentUser()?.is_super_admin === true;

/** URL of a page that exists in both areas, for example areaUrl('/profile'). */
export const areaUrl = (path) => (can('dashboard.admin') ? `/admin${path}` : path);
