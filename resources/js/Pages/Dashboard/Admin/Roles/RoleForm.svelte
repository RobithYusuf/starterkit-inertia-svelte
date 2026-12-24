<script>
    // Shared by the create and edit pages.
    import Alert from '@/Components/UI/Alert.svelte';
    import Button from '@/Components/UI/Button.svelte';
    import Card from '@/Components/UI/Card.svelte';
    import Checkbox from '@/Components/UI/Form/Checkbox.svelte';
    import FormError from '@/Components/UI/Form/FormError.svelte';
    import TextInput from '@/Components/UI/Form/TextInput.svelte';

    let { form, permissionGroups, submitLabel, nameLocked = false, readonly = false, onsubmit } = $props();

    let groups = $derived(Object.entries(permissionGroups));

    const isGranted = (permission) => readonly || form.permissions.includes(permission);
    const countGranted = (permissions) => permissions.filter(isGranted).length;

    function setPermissions(names, granted) {
        const others = form.permissions.filter((permission) => !names.includes(permission));

        form.permissions = granted ? [...others, ...names] : others;
    }

    function submit(event) {
        event.preventDefault();
        onsubmit();
    }
</script>

{#if readonly}
    <div class="mb-6">
        <Alert variant="warning" title="Protected role">
            The super admin role always has every permission and cannot be changed.
        </Alert>
    </div>
{/if}

<form onsubmit={submit}>
    <div class="grid items-start gap-6 lg:grid-cols-3">
        <Card title="Role">
            <TextInput
                label="Name"
                name="name"
                placeholder="e.g. editor"
                bind:value={form.name}
                error={form.errors.name}
                hint={nameLocked ? 'System roles cannot be renamed.' : ''}
                readonly={nameLocked}
                maxlength="255"
                required
            />
            <p class="mt-4 text-sm text-gray-600">
                Permissions granted: {countGranted(groups.flatMap(([, permissions]) => permissions))}
            </p>
        </Card>

        <div class="space-y-4 lg:col-span-2">
            <FormError message={form.errors.permissions} className="" />

            {#each groups as [group, permissions] (group)}
                {const granted = $derived(countGranted(permissions))}
                <Card padding="p-0">
                    <div class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-4 py-3">
                        <Checkbox
                            size="sm"
                            label={group}
                            checked={granted === permissions.length}
                            indeterminate={granted > 0 && granted < permissions.length}
                            disabled={readonly}
                            onchange={(checked) => setPermissions(permissions, checked)}
                        />
                        <span class="shrink-0 text-xs text-gray-500">{granted} of {permissions.length}</span>
                    </div>
                    <div class="grid gap-3 p-4 sm:grid-cols-2 md:grid-cols-3">
                        {#each permissions as permission (permission)}
                            <Checkbox
                                size="sm"
                                label={permission.slice(group.length + 1) || permission}
                                checked={isGranted(permission)}
                                disabled={readonly}
                                onchange={(checked) => setPermissions([permission], checked)}
                            />
                        {/each}
                    </div>
                </Card>
            {/each}
        </div>
    </div>

    <div class="mt-6 flex justify-end gap-3">
        <Button href="/admin/roles" variant="secondary">{readonly ? 'Back' : 'Cancel'}</Button>
        {#if !readonly}
            <Button type="submit" icon="fas fa-save" loading={form.processing}>{submitLabel}</Button>
        {/if}
    </div>
</form>
