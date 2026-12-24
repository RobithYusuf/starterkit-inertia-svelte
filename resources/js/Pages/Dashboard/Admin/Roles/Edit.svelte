<script>
    import { useForm } from '@inertiajs/svelte';
    import PageHeader from '@/Components/Dashboard/PageHeader.svelte';
    import RoleForm from './RoleForm.svelte';

    let { role, permissionGroups } = $props();

    const form = useForm(() => ({ name: role.name, permissions: [...role.permissions] }));
</script>

<PageHeader
    title="Edit Role"
    description="Choose what the {role.name} role may do"
    breadcrumbs={[{ label: 'Roles', href: '/admin/roles' }, { label: 'Edit' }]}
/>

<RoleForm
    {form}
    {permissionGroups}
    submitLabel="Save changes"
    nameLocked={role.is_protected}
    readonly={role.is_super_admin}
    onsubmit={() => form.put(`/admin/roles/${role.id}`)}
/>
