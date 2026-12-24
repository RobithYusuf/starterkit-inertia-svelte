import { areaUrl, can, isSuperAdmin } from '@/Utils/auth.js';

/**
 * The sidebar menu. Add your own pages here: items without "visible" are shown
 * to everyone, and groups without visible items are hidden.
 */
export function navigation() {
    const inAdmin = can('dashboard.admin');

    return [
        {
            name: 'Main',
            items: [
                { name: 'Dashboard', href: areaUrl('/dashboard'), icon: 'fas fa-home' },
                { name: 'Users', href: '/admin/users', icon: 'fas fa-users', visible: inAdmin && can('user.view') },
                { name: 'Roles', href: '/admin/roles', icon: 'fas fa-user-tag', visible: isSuperAdmin() },
                { name: 'Permissions', href: '/admin/permissions', icon: 'fas fa-key', visible: isSuperAdmin() },
            ],
        },
        {
            name: 'Account',
            items: [
                {
                    name: 'Profile',
                    href: areaUrl('/profile'),
                    icon: 'fas fa-user-circle',
                    visible: can('profile.view'),
                },
                {
                    name: 'Sessions',
                    href: areaUrl('/sessions'),
                    icon: 'fas fa-desktop',
                    visible: can('sessions.view'),
                },
            ],
        },
    ]
        .map((group) => ({ ...group, items: group.items.filter((item) => item.visible !== false) }))
        .filter((group) => group.items.length > 0);
}
