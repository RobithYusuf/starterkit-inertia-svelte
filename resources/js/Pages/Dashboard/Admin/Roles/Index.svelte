<script>
    import { router } from '@inertiajs/svelte';
    import DataTable from '@/Components/Dashboard/DataTable/DataTable.svelte';
    import TableAction from '@/Components/Dashboard/DataTable/TableAction.svelte';
    import PageHeader from '@/Components/Dashboard/PageHeader.svelte';
    import Badge from '@/Components/UI/Badge.svelte';
    import Button from '@/Components/UI/Button.svelte';
    import Card from '@/Components/UI/Card.svelte';
    import ConfirmModal from '@/Components/UI/ConfirmModal.svelte';
    import TextInput from '@/Components/UI/Form/TextInput.svelte';
    import { useTable } from '@/Utils/table.svelte.js';

    let { roles, filters, perPageOptions } = $props();

    const table = useTable('/admin/roles', () => filters);

    const columns = [
        { key: 'name', label: 'Role', type: 'role' },
        { key: 'permissions', label: 'Permissions', type: 'permissions' },
        { key: 'users_count', label: 'Users', type: 'number' },
        { key: 'created_at', label: 'Created', type: 'date' },
    ];

    let toDelete = $state.raw(null);
    let showDelete = $state(false);
    let deleting = $state(false);

    function destroy() {
        router.delete(`/admin/roles/${toDelete.id}`, {
            preserveScroll: true,
            onStart: () => (deleting = true),
            onFinish: () => {
                deleting = false;
                showDelete = false;
            },
        });
    }
</script>

<PageHeader title="Roles" description="Manage roles and what they may do" breadcrumbs={[{ label: 'Roles' }]}>
    {#snippet actions()}
        <Button href="/admin/roles/create" icon="fas fa-plus">Add role</Button>
    {/snippet}
</PageHeader>

<Card margin="mb-4">
    <div class="max-w-md">
        <TextInput
            type="search"
            icon="fas fa-search"
            placeholder="Search roles..."
            aria-label="Search roles"
            bind:value={table.filters.search}
            oninput={table.search}
        />
    </div>
</Card>

<DataTable {columns} rows={roles} {table} {perPageOptions} emptyMessage="No roles found">
    {#snippet cell(role, column)}
        {#if column.type === 'role'}
            <span class="font-medium">{role.name}</span>
            {#if role.is_protected}
                <span class="ml-2"><Badge size="sm">System</Badge></span>
            {/if}
        {:else if role.is_super_admin}
            <Badge variant="success" size="sm">All permissions</Badge>
        {:else}
            <div class="flex max-w-sm flex-wrap gap-1">
                {#each role.permissions.slice(0, 3) as permission (permission)}
                    <Badge size="sm">{permission}</Badge>
                {:else}
                    <span class="text-gray-400">None</span>
                {/each}
                {#if role.permissions.length > 3}
                    <Badge variant="info" size="sm">+{role.permissions.length - 3} more</Badge>
                {/if}
            </div>
        {/if}
    {/snippet}

    {#snippet actions(role)}
        <TableAction
            icon="fas {role.is_super_admin ? 'fa-eye' : 'fa-edit'}"
            label="{role.is_super_admin ? 'View' : 'Edit'} {role.name}"
            variant="primary"
            href="/admin/roles/{role.id}/edit"
        />
        {#if !role.is_protected}
            <TableAction
                icon="fas fa-trash"
                label="Delete {role.name}"
                variant="danger"
                onclick={() => {
                    toDelete = role;
                    showDelete = true;
                }}
            />
        {/if}
    {/snippet}
</DataTable>

<ConfirmModal
    show={showDelete}
    title="Delete role"
    confirmLabel="Delete"
    confirmType="danger"
    isLoading={deleting}
    onconfirm={destroy}
    oncancel={() => (showDelete = false)}
>
    Are you sure you want to delete the role <strong class="text-gray-900">{toDelete?.name}</strong>? This cannot be
    undone.
</ConfirmModal>
