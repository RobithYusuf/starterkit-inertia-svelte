<script>
    import { useForm } from '@inertiajs/svelte';
    import PageHeader from '@/Components/Dashboard/PageHeader.svelte';
    import UserForm from './UserForm.svelte';

    let { user, isSelf, availableRoles } = $props();

    const form = useForm(() => ({
        name: user.name,
        email: user.email,
        password: '',
        password_confirmation: '',
        role: user.role,
        is_active: user.is_active,
    }));
</script>

<PageHeader
    title="Edit User"
    description="Update the account of {user.name}"
    breadcrumbs={[{ label: 'Users', href: '/admin/users' }, { label: 'Edit' }]}
/>

<UserForm {form} {availableRoles} {isSelf} onsubmit={() => form.put(`/admin/users/${user.id}`)} />
