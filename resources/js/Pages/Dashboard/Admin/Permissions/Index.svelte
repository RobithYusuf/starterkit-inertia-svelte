<script>
    import { router } from '@inertiajs/svelte';
    import { SvelteSet } from 'svelte/reactivity';
    import TableAction from '@/Components/Dashboard/DataTable/TableAction.svelte';
    import PageHeader from '@/Components/Dashboard/PageHeader.svelte';
    import Badge from '@/Components/UI/Badge.svelte';
    import Button from '@/Components/UI/Button.svelte';
    import Card from '@/Components/UI/Card.svelte';
    import ConfirmModal from '@/Components/UI/ConfirmModal.svelte';

    let { roles, permissionGroups } = $props();

    const collapsed = new SvelteSet();
    const saving = new SvelteSet();

    let toDelete = $state.raw(null);
    let showDelete = $state(false);
    let deleting = $state(false);

    function toggleGroup(name) {
        if (!collapsed.delete(name)) collapsed.add(name);
    }

    function toggleAll() {
        if (collapsed.size > 0) collapsed.clear();
        else permissionGroups.forEach((group) => collapsed.add(group.name));
    }

    function togglePermission(permission, role) {
        const cell = `${permission.id}-${role.id}`;

        router.put(
            `/admin/permissions/${permission.id}/roles/${role.id}`,
            { enabled: !permission.role_ids.includes(role.id) },
            {
                preserveScroll: true,
                preserveState: true,
                only: ['permissionGroups'],
                onStart: () => saving.add(cell),
                onFinish: () => saving.delete(cell),
            },
        );
    }

    function destroy() {
        router.delete(`/admin/permissions/${toDelete.id}`, {
            preserveScroll: true,
            onStart: () => (deleting = true),
            onFinish: () => {
                deleting = false;
                showDelete = false;
            },
        });
    }
</script>

<PageHeader
    title="Permissions"
    description="Choose what each role may do. Changes are saved immediately."
    breadcrumbs={[{ label: 'Permissions' }]}
>
    {#snippet actions()}
        <Button variant="secondary" onclick={toggleAll}>{collapsed.size > 0 ? 'Expand all' : 'Collapse all'}</Button>
        <Button href="/admin/permissions/create" icon="fas fa-plus">Add permission</Button>
    {/snippet}
</PageHeader>

<Card padding="p-0" className="overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs font-semibold tracking-wider text-gray-600 uppercase">
                <tr>
                    <th scope="col" class="sticky left-0 z-10 bg-gray-50 px-4 py-3 text-left">Permission</th>
                    {#each roles as role (role.id)}
                        <th scope="col" class="min-w-28 px-3 py-3 text-center">{role.name}</th>
                    {/each}
                    <th scope="col" class="w-16 px-3 py-3"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                {#each permissionGroups as group (group.name)}
                    {const isOpen = $derived(!collapsed.has(group.name))}
                    <tr class="bg-gray-100">
                        <th scope="colgroup" colspan={roles.length + 2} class="p-0 text-left">
                            <button
                                type="button"
                                onclick={() => toggleGroup(group.name)}
                                class="sticky left-0 flex items-center gap-3 px-4 py-2 font-semibold text-gray-700 capitalize"
                                aria-expanded={isOpen}
                            >
                                <i
                                    class="fas fa-chevron-right w-3 text-xs text-gray-500 transition-transform {isOpen
                                        ? 'rotate-90'
                                        : ''}"
                                    aria-hidden="true"
                                ></i>
                                {group.name}
                                <Badge size="sm">{group.permissions.length}</Badge>
                            </button>
                        </th>
                    </tr>

                    {#if isOpen}
                        {#each group.permissions as permission (permission.id)}
                            <tr class="group">
                                <th
                                    scope="row"
                                    class="sticky left-0 z-10 bg-white px-4 py-2.5 text-left font-normal text-gray-900 group-hover:bg-gray-50"
                                >
                                    <code>{permission.name}</code>
                                </th>
                                {#each roles as role (role.id)}
                                    {const isGranted = $derived(permission.role_ids.includes(role.id))}
                                    {const isSaving = $derived(saving.has(`${permission.id}-${role.id}`))}
                                    <td class="px-3 py-2.5 text-center group-hover:bg-gray-50">
                                        {#if role.is_super_admin}
                                            <i
                                                class="fas fa-lock text-gray-400"
                                                title="Always granted"
                                                aria-hidden="true"
                                            ></i>
                                            <span class="sr-only">Always granted</span>
                                        {:else}
                                            <button
                                                type="button"
                                                role="checkbox"
                                                aria-checked={isGranted}
                                                aria-label="{permission.name} for {role.name}"
                                                disabled={isSaving}
                                                onclick={() => togglePermission(permission, role)}
                                                class="inline-flex size-8 items-center justify-center rounded transition-colors disabled:opacity-50
                                                    {isGranted
                                                    ? 'bg-primary-600 text-white hover:bg-primary-700'
                                                    : 'bg-gray-200 text-gray-500 hover:bg-gray-300'}"
                                            >
                                                <i
                                                    class="fas {isSaving
                                                        ? 'fa-spinner fa-spin'
                                                        : isGranted
                                                          ? 'fa-check'
                                                          : 'fa-times'}"
                                                    aria-hidden="true"
                                                ></i>
                                            </button>
                                        {/if}
                                    </td>
                                {/each}
                                <td class="px-3 py-2.5 text-right group-hover:bg-gray-50">
                                    {#if !permission.is_protected}
                                        <TableAction
                                            icon="fas fa-trash"
                                            label="Delete {permission.name}"
                                            variant="danger"
                                            onclick={() => {
                                                toDelete = permission;
                                                showDelete = true;
                                            }}
                                        />
                                    {/if}
                                </td>
                            </tr>
                        {/each}
                    {/if}
                {/each}
            </tbody>
        </table>
    </div>
</Card>

<ConfirmModal
    show={showDelete}
    title="Delete permission"
    confirmLabel="Delete"
    confirmType="danger"
    isLoading={deleting}
    onconfirm={destroy}
    oncancel={() => (showDelete = false)}
>
    Are you sure you want to delete <strong class="text-gray-900">{toDelete?.name}</strong>? It will be removed from
    every role.
</ConfirmModal>
