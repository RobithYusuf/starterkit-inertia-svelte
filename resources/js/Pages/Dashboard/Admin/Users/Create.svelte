<script>
    import { useForm } from '@inertiajs/svelte';
    import PageHeader from '@/Components/Dashboard/PageHeader.svelte';
    import UserForm from './UserForm.svelte';

    let { availableRoles } = $props();

    const form = useForm(() => ({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        role: availableRoles.includes('member') ? 'member' : (availableRoles[0] ?? ''),
        is_active: true,
    }));
</script>

<PageHeader
    title="Create User"
    description="Add a new user to the system"
    breadcrumbs={[{ label: 'Users', href: '/admin/users' }, { label: 'Create' }]}
/>

<UserForm {form} {availableRoles} isNew onsubmit={() => form.post('/admin/users')} />
