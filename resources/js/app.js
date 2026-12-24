import { createInertiaApp, router } from '@inertiajs/svelte';
import DashboardLayout from '@/Components/Layouts/DashboardLayout.svelte';
import { alertStore } from '@/Stores/alertStore.svelte.js';
import { restoreTheme } from '@/Stores/themeStore.svelte.js';

const pages = import.meta.glob('./Pages/**/*.svelte');

restoreTheme();

// Shows redirect()->with('success' | 'error' | 'warning' | 'info', '...') as a toast.
router.on('flash', ({ detail: { flash } }) => {
    for (const type of ['success', 'error', 'warning', 'info']) {
        if (flash[type]) alertStore.add(flash[type], type);
    }
});

createInertiaApp({
    resolve: (name) => {
        const page = pages[`./Pages/${name}.svelte`];

        if (!page) throw new Error(`Page not found: ${name}`);

        return page();
    },
    // Used by pages that do not export their own layout.
    layout: (name) => (name.startsWith('Dashboard/') ? DashboardLayout : undefined),
    progress: { color: 'var(--theme-primary-600)' },
});
