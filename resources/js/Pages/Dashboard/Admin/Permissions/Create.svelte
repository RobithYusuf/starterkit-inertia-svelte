<script>
    import { useForm } from '@inertiajs/svelte';
    import PageHeader from '@/Components/Dashboard/PageHeader.svelte';
    import Button from '@/Components/UI/Button.svelte';
    import Card from '@/Components/UI/Card.svelte';
    import Checkbox from '@/Components/UI/Form/Checkbox.svelte';
    import FormError from '@/Components/UI/Form/FormError.svelte';
    import TextInput from '@/Components/UI/Form/TextInput.svelte';

    let { groups, roles } = $props();

    const actions = ['view', 'create', 'edit', 'delete', 'export', 'import'];

    const form = useForm({ group: '', action: '', roles: [] });

    let name = $derived(form.group && form.action ? `${form.group}.${form.action}` : '');

    function toggleRole(role, granted) {
        form.roles = granted ? [...form.roles, role] : form.roles.filter((other) => other !== role);
    }

    function submit(event) {
        event.preventDefault();
        form.transform((data) => ({ name, roles: data.roles })).post('/admin/permissions');
    }
</script>

{#snippet suggestions(id, values)}
    <datalist {id}>
        {#each values as value (value)}
            <option {value}></option>
        {/each}
    </datalist>
{/snippet}

<PageHeader
    title="Create Permission"
    description="Create a new permission and assign it to roles"
    breadcrumbs={[{ label: 'Permissions', href: '/admin/permissions' }, { label: 'Create' }]}
/>

<form onsubmit={submit}>
    <div class="grid items-start gap-6 lg:grid-cols-2">
        <Card title="Permission">
            <div class="space-y-4">
                <TextInput
                    label="Module"
                    placeholder="e.g. post"
                    bind:value={form.group}
                    list="permission-groups"
                    autocomplete="off"
                    required
                />
                <TextInput
                    label="Action"
                    placeholder="e.g. view"
                    bind:value={form.action}
                    list="permission-actions"
                    autocomplete="off"
                    required
                />
                {@render suggestions('permission-groups', groups)}
                {@render suggestions('permission-actions', actions)}

                <p class="text-sm text-gray-600">
                    Check it in your code as
                    <code class="rounded bg-gray-100 px-2 py-1 text-gray-900">{name || 'module.action'}</code>
                </p>
                <FormError message={form.errors.name} className="" />
            </div>
        </Card>

        <Card title="Roles" subtitle="Super admins always have every permission">
            <div class="space-y-3">
                <FormError message={form.errors.roles} className="" />
                {#each roles as role (role)}
                    <Checkbox
                        size="sm"
                        label={role}
                        checked={form.roles.includes(role)}
                        onchange={(granted) => toggleRole(role, granted)}
                    />
                {/each}
            </div>
        </Card>
    </div>

    <div class="mt-6 flex justify-end gap-3">
        <Button href="/admin/permissions" variant="secondary">Cancel</Button>
        <Button type="submit" icon="fas fa-save" loading={form.processing}>Create permission</Button>
    </div>
</form>
