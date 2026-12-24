<script>
    import EmptyState from '@/Components/UI/EmptyState.svelte';
    import Select from '@/Components/UI/Form/Select.svelte';
    import Pagination from '@/Components/UI/Pagination.svelte';
    import TableCell from './TableCell.svelte';

    /**
     * columns: { key, label, type?, sortable?, align?, className?, badgeVariants? }
     *   type: text, user, badge, status, date, number, currency, or the name of your
     *   own type, which is rendered by the "cell" snippet.
     * rows: a Laravel paginator, or an array of rows.
     * table: the state from useTable(), needed for sorting and pagination.
     */
    let {
        columns = [],
        rows = [],
        table = null,
        perPageOptions = [],
        emptyMessage = 'No data found',
        emptyDescription = '',
        cell,
        actions,
    } = $props();

    const cellTypes = ['text', 'user', 'badge', 'status', 'date', 'number', 'currency'];

    let data = $derived(Array.isArray(rows) ? rows : rows.data);
    let loading = $derived(table?.loading ?? false);

    const alignment = { center: 'text-center', right: 'text-right' };

    // Supports nested values, for example 'author.name'.
    const valueOf = (row, key) => key.split('.').reduce((value, part) => value?.[part], row);

    const orderOf = (column) => (table?.filters.sort_field === column.key ? table.filters.sort_order : null);

    function sort(column) {
        table.sort({ field: column.key, order: orderOf(column) === 'asc' ? 'desc' : 'asc' });
    }
</script>

<div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
    <div class="overflow-x-auto transition-opacity {loading ? 'opacity-50' : ''}" aria-busy={loading}>
        <table class="w-full text-sm text-gray-900">
            <thead class="border-b border-gray-200 bg-gray-50 text-xs tracking-wider text-gray-600 uppercase">
                <tr>
                    {#each columns as column (column.key)}
                        {const order = $derived(orderOf(column))}
                        <th
                            scope="col"
                            class="px-4 py-3 font-semibold {alignment[column.align] ?? 'text-left'} {column.className ??
                                ''}"
                            aria-sort={order ? (order === 'asc' ? 'ascending' : 'descending') : undefined}
                        >
                            {#if column.sortable && table}
                                <button
                                    type="button"
                                    onclick={() => sort(column)}
                                    class="inline-flex items-center gap-1.5 font-semibold uppercase hover:text-gray-900"
                                >
                                    {column.label}
                                    <i
                                        class="fas {order
                                            ? `fa-sort-${order === 'asc' ? 'up' : 'down'}`
                                            : 'fa-sort'} {order ? 'text-primary-600' : 'text-gray-400'}"
                                        aria-hidden="true"
                                    ></i>
                                </button>
                            {:else}
                                {column.label}
                            {/if}
                        </th>
                    {/each}
                    {#if actions}
                        <th scope="col" class="px-4 py-3 text-right font-semibold">Actions</th>
                    {/if}
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                {#each data as row, index (row.id ?? index)}
                    <tr class="transition-colors hover:bg-gray-50">
                        {#each columns as column (column.key)}
                            {const type = $derived(column.type ?? 'text')}
                            <td class="px-4 py-3 {alignment[column.align] ?? ''} {column.className ?? ''}">
                                {#if cell && !cellTypes.includes(type)}
                                    {@render cell(row, column)}
                                {:else}
                                    <TableCell
                                        value={valueOf(row, column.key)}
                                        {type}
                                        {row}
                                        badgeVariants={column.badgeVariants}
                                    />
                                {/if}
                            </td>
                        {/each}
                        {#if actions}
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">{@render actions(row)}</div>
                            </td>
                        {/if}
                    </tr>
                {:else}
                    <tr>
                        <td colspan={columns.length + (actions ? 1 : 0)}>
                            <EmptyState title={emptyMessage} description={emptyDescription} />
                        </td>
                    </tr>
                {/each}
            </tbody>
        </table>
    </div>

    {#if table && rows.total > 0}
        <div
            class="flex flex-col items-center justify-between gap-4 border-t border-gray-200 bg-gray-50 px-4 py-3 lg:flex-row"
        >
            {#if perPageOptions.length > 1}
                <div class="flex shrink-0 items-center gap-2 text-sm text-gray-600">
                    Show
                    <div class="w-20">
                        <Select
                            value={table.filters.per_page}
                            options={perPageOptions}
                            size="sm"
                            onchange={table.setPerPage}
                            aria-label="Rows per page"
                        />
                    </div>
                    rows
                </div>
            {/if}
            <Pagination meta={rows} onpageChange={table.load} />
        </div>
    {/if}
</div>
