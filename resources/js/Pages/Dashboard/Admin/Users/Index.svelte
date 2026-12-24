<script>
    import { router } from '@inertiajs/svelte';
    import DataTable from '@/Components/Dashboard/DataTable/DataTable.svelte';
    import TableAction from '@/Components/Dashboard/DataTable/TableAction.svelte';
    import PageHeader from '@/Components/Dashboard/PageHeader.svelte';
    import Avatar from '@/Components/UI/Avatar.svelte';
    import Button from '@/Components/UI/Button.svelte';
    import Card from '@/Components/UI/Card.svelte';
    import ConfirmModal from '@/Components/UI/ConfirmModal.svelte';
    import Select from '@/Components/UI/Form/Select.svelte';
    import TextInput from '@/Components/UI/Form/TextInput.svelte';
    import Modal from '@/Components/UI/Modal.svelte';
    import { can } from '@/Utils/auth.js';
    import { formatDate } from '@/Utils/formatters.js';
    import { useTable } from '@/Utils/table.svelte.js';

    let { users, filters, availableRoles, perPageOptions } = $props();

    const table = useTable('/admin/users', () => filters);

    const columns = [
        { key: 'name', label: 'Name', type: 'user', sortable: true },
        { key: 'role', label: 'Role', type: 'badge', badgeVariants: { 'super-admin': 'danger', admin: 'warning' } },
        { key: 'is_active', label: 'Status', type: 'status', sortable: true },
        { key: 'created_at', label: 'Joined', type: 'date', sortable: true },
    ];

    // The last value stays in place while the modal fades out.
    let viewed = $state.raw(null);
    let showDetails = $state(false);
    let toDelete = $state.raw(null);
    let showDelete = $state(false);
    let deleting = $state(false);

    let details = $derived(
        viewed
            ? {
                  Role: viewed.role ?? '-',
                  Status: viewed.is_active ? 'Active' : 'Inactive',
                  Joined: formatDate(viewed.created_at),
                  'Last updated': formatDate(viewed.updated_at),
                  'Email verified': viewed.email_verified_at ? formatDate(viewed.email_verified_at) : 'Not verified',
              }
            : {},
    );

    function destroy() {
        router.delete(`/admin/users/${toDelete.id}`, {
            preserveScroll: true,
            onStart: () => (deleting = true),
            onFinish: () => {
                deleting = false;
                showDelete = false;
            },
        });
    }
</script>

<PageHeader title="Users" description="Manage the users of the application" breadcrumbs={[{ label: 'Users' }]}>
    {#snippet actions()}
        {#if can('user.create')}
            <Button href="/admin/users/create" icon="fas fa-plus">Add user</Button>
        {/if}
    {/snippet}
</PageHeader>

<Card margin="mb-4">
    <div class="grid gap-3 md:grid-cols-4">
        <div class="md:col-span-2">
            <TextInput
                type="search"
                icon="fas fa-search"
                placeholder="Search by name or email..."
                aria-label="Search users"
                bind:value={table.filters.search}
                oninput={table.search}
            />
        </div>
        <Select
            aria-label="Filter by role"
            bind:value={table.filters.role}
            options={[{ value: '', label: 'All roles' }, ...availableRoles]}
            onchange={() => table.load()}
        />
        <Select
            aria-label="Filter by status"
            bind:value={table.filters.is_active}
            options={[
                { value: '', label: 'All statuses' },
                { value: '1', label: 'Active' },
                { value: '0', label: 'Inactive' },
            ]}
            onchange={() => table.load()}
        />
    </div>
</Card>

<DataTable
    {columns}
    rows={users}
    {table}
    {perPageOptions}
    emptyMessage="No users found"
    emptyDescription="Try adjusting your search or filters."
>
    {#snippet actions(user)}
        <TableAction
            icon="fas fa-eye"
            label="View {user.name}"
            onclick={() => {
                viewed = user;
                showDetails = true;
            }}
        />
        {#if user.can.edit}
            <TableAction
                icon="fas fa-edit"
                label="Edit {user.name}"
                variant="primary"
                href="/admin/users/{user.id}/edit"
            />
        {/if}
        {#if user.can.delete}
            <TableAction
                icon="fas fa-trash"
                label="Delete {user.name}"
                variant="danger"
                onclick={() => {
                    toDelete = user;
                    showDelete = true;
                }}
            />
        {/if}
    {/snippet}
</DataTable>

<ConfirmModal
    show={showDelete}
    title="Delete user"
    confirmLabel="Delete"
    confirmType="danger"
    isLoading={deleting}
    onconfirm={destroy}
    oncancel={() => (showDelete = false)}
>
    Are you sure you want to delete <strong class="text-gray-900">{toDelete?.name}</strong>? This cannot be undone.
</ConfirmModal>

<Modal show={showDetails} title="User details" onclose={() => (showDetails = false)}>
    <div class="flex items-center gap-4 border-b border-gray-200 pb-5">
        <Avatar name={viewed?.name} src={viewed?.avatar} size="xl" />
        <div class="min-w-0">
            <p class="truncate text-lg font-semibold">{viewed?.name}</p>
            <p class="truncate text-sm text-gray-500">{viewed?.email}</p>
        </div>
    </div>
    <dl class="mt-5 grid gap-5 text-sm sm:grid-cols-2">
        {#each Object.entries(details) as [label, value] (label)}
            <div>
                <dt class="font-medium text-gray-500">{label}</dt>
                <dd class="mt-1">{value}</dd>
            </div>
        {/each}
    </dl>

    {#snippet footer()}
        {#if viewed?.can.edit}
            <Button href="/admin/users/{viewed.id}/edit" icon="fas fa-edit">Edit user</Button>
        {/if}
        <Button variant="secondary" onclick={() => (showDetails = false)}>Close</Button>
    {/snippet}
</Modal>
