<script>
    import { page, useForm } from '@inertiajs/svelte';
    import PageHeader from '@/Components/Dashboard/PageHeader.svelte';
    import Avatar from '@/Components/UI/Avatar.svelte';
    import Badge from '@/Components/UI/Badge.svelte';
    import Button from '@/Components/UI/Button.svelte';
    import Card from '@/Components/UI/Card.svelte';
    import EmailInput from '@/Components/UI/Form/EmailInput.svelte';
    import PasswordInput from '@/Components/UI/Form/PasswordInput.svelte';
    import TextInput from '@/Components/UI/Form/TextInput.svelte';
    import { areaUrl, can } from '@/Utils/auth.js';
    import { formatDate } from '@/Utils/formatters.js';

    let { user, twoFactorEnabled } = $props();

    let readonly = $derived(!can('profile.edit'));

    const profileForm = useForm(() => ({ name: user.name, email: user.email }));
    const passwordForm = useForm({ current_password: '', password: '', password_confirmation: '' });

    function updateProfile(event) {
        event.preventDefault();
        profileForm.put('/profile', { preserveScroll: true });
    }

    function updatePassword(event) {
        event.preventDefault();
        passwordForm.put('/profile/password', {
            preserveScroll: true,
            onSuccess: () => passwordForm.reset(),
            onError: () => passwordForm.reset('current_password'),
        });
    }
</script>

<PageHeader
    title="Profile"
    description="Manage your account information and security"
    breadcrumbs={[{ label: 'Profile' }]}
/>

<div class="grid items-start gap-6 lg:grid-cols-3">
    <Card padding="p-6">
        <div class="flex flex-col items-center gap-3 text-center">
            <Avatar name={user.name} src={user.avatar} size="2xl" />
            <div class="max-w-full">
                <p class="truncate text-lg font-semibold text-gray-900">{user.name}</p>
                <p class="truncate text-sm text-gray-500">{user.email}</p>
            </div>
            {#if user.role}
                <Badge variant="primary" size="sm">{user.role}</Badge>
            {/if}
            <p class="text-sm text-gray-500">Member since {formatDate(user.created_at)}</p>
        </div>
    </Card>

    <div class="space-y-6 lg:col-span-2">
        <Card title="Profile information" padding="p-5">
            <form onsubmit={updateProfile} class="space-y-4">
                <TextInput
                    label="Full Name"
                    name="name"
                    icon="fas fa-user"
                    bind:value={profileForm.name}
                    error={profileForm.errors.name}
                    autocomplete="name"
                    maxlength="255"
                    {readonly}
                    required
                />
                <EmailInput
                    label="Email Address"
                    name="email"
                    bind:value={profileForm.email}
                    error={profileForm.errors.email}
                    {readonly}
                    required
                />
                {#if !readonly}
                    <div class="flex justify-end">
                        <Button
                            type="submit"
                            icon="fas fa-save"
                            loading={profileForm.processing}
                            disabled={!profileForm.isDirty}
                        >
                            Save changes
                        </Button>
                    </div>
                {/if}
            </form>
        </Card>

        {#if !readonly}
            <Card title="Password" subtitle="Changing it signs you out on your other devices" padding="p-5">
                <form onsubmit={updatePassword} class="space-y-4">
                    <PasswordInput
                        label="Current Password"
                        name="current_password"
                        bind:value={passwordForm.current_password}
                        error={passwordForm.errors.current_password}
                        required
                    />
                    <PasswordInput
                        label="New Password"
                        name="password"
                        bind:value={passwordForm.password}
                        error={passwordForm.errors.password}
                        autocomplete="new-password"
                        showStrength
                        required
                    />
                    <PasswordInput
                        label="Confirm New Password"
                        name="password_confirmation"
                        bind:value={passwordForm.password_confirmation}
                        error={passwordForm.errors.password_confirmation}
                        autocomplete="new-password"
                        required
                    />
                    <div class="flex justify-end">
                        <Button type="submit" icon="fas fa-key" loading={passwordForm.processing}>
                            Update password
                        </Button>
                    </div>
                </form>
            </Card>

            {#if page.props.app.features.twoFactor}
                <Card padding="p-5">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h2 class="font-semibold text-gray-900">
                                Two-factor authentication
                                <Badge variant={twoFactorEnabled ? 'success' : 'warning'} size="sm">
                                    {twoFactorEnabled ? 'Enabled' : 'Disabled'}
                                </Badge>
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">Ask for a code from your phone when you sign in</p>
                        </div>
                        <Button href={areaUrl('/profile/two-factor')} variant="secondary" icon="fas fa-shield-alt">
                            {twoFactorEnabled ? 'Manage' : 'Set up'}
                        </Button>
                    </div>
                </Card>
            {/if}
        {/if}
    </div>
</div>
