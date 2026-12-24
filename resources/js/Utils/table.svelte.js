import { router } from '@inertiajs/svelte';
import { onDestroy } from 'svelte';

/**
 * Keeps the filters, sorting and pagination of a table in sync with the URL.
 *
 * @param {string} url - The index URL of the resource
 * @param {() => Object} initial - Returns the "filters" prop sent by the controller
 */
export function useTable(url, initial) {
    const filters = $state({ ...initial() });
    let loading = $state(false);
    let timeout;

    // A pending search must not pull the user back after leaving the page.
    onDestroy(() => clearTimeout(timeout));

    function load(page = 1) {
        clearTimeout(timeout);

        const query = Object.fromEntries(
            Object.entries({ ...filters, page }).filter(([, value]) => value !== '' && value !== null),
        );

        router.get(url, query, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onStart: () => (loading = true),
            onFinish: () => (loading = false),
        });
    }

    return {
        filters,
        get loading() {
            return loading;
        },
        load,
        /** Reload from the first page once the user stops typing. */
        search() {
            clearTimeout(timeout);
            timeout = setTimeout(load, 300);
        },
        sort({ field, order }) {
            filters.sort_field = field;
            filters.sort_order = order;
            load();
        },
        setPerPage(value) {
            filters.per_page = value;
            load();
        },
    };
}
