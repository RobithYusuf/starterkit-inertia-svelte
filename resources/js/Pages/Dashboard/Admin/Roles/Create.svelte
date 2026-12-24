<script>
    import { useForm } from '@inertiajs/svelte';
    import PageHeader from '@/Components/Dashboard/PageHeader.svelte';
    import RoleForm from './RoleForm.svelte';

    let { permissionGroups } = $props();

    const form = useForm({ name: '', permissions: [] });
</script>

<PageHeader
    title="Create Role"
    description="Create a new role and choose what it may do"
    breadcrumbs={[{ label: 'Roles', href: '/admin/roles' }, { label: 'Create' }]}
/>

<RoleForm {form} {permissionGroups} submitLabel="Create role" onsubmit={() => form.post('/admin/roles')} />
