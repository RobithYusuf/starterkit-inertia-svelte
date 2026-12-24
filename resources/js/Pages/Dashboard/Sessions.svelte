<script>
    import { useForm } from '@inertiajs/svelte';
    import PageHeader from '@/Components/Dashboard/PageHeader.svelte';
    import Alert from '@/Components/UI/Alert.svelte';
    import Badge from '@/Components/UI/Badge.svelte';
    import Button from '@/Components/UI/Button.svelte';
    import Card from '@/Components/UI/Card.svelte';
    import PasswordInput from '@/Components/UI/Form/PasswordInput.svelte';
    import Modal from '@/Components/UI/Modal.svelte';
    import { areaUrl, can } from '@/Utils/auth.js';

    let { supported, sessions } = $props();

    let showModal = $state(false);
    // The session to log out, or null for every other session.
    let selected = $state.raw(null);

    let canRevoke = $derived(can('sessions.revoke'));

    const form = useForm({ password: '' });

    const deviceIcons = { mobile: 'fas fa-mobile-alt', tablet: 'fas fa-tablet-alt' };

    function ask(session) {
        selected = session;
        form.resetAndClearErrors();
        showModal = true;
    }

    function logout(event) {
        event.preventDefault();
        form.delete(selected ? `/sessions/${selected.id}` : '/sessions', {
            preserveScroll: true,
            onSuccess: () => (showModal = false),
            onError: () => form.reset(),
        });
    }
</script>

<PageHeader
    title="Browser sessions"
    description="See where you are signed in, and sign out other devices"
    breadcrumbs={[{ label: 'Profile', href: areaUrl('/profile') }, { label: 'Sessions' }]}
/>

{#if supported}
    <Card title="Active sessions" padding="p-0">
        {#snippet actions()}
            {#if canRevoke && sessions.length > 1}
                <Button variant="danger" size="sm" icon="fas fa-sign-out-alt" onclick={() => ask(null)}>
                    Log out other sessions
                </Button>
            {/if}
        {/snippet}

        <ul class="divide-y divide-gray-200">
            {#each sessions as session (session.id)}
                <li class="flex flex-wrap items-center gap-4 p-4">
                    <div class="flex size-11 items-center justify-center rounded-full bg-gray-100 text-gray-600">
                        <i class="{deviceIcons[session.device.type] ?? 'fas fa-desktop'} text-lg" aria-hidden="true"
                        ></i>
                    </div>
                    <div class="min-w-0 flex-1 text-sm">
                        <p class="font-medium text-gray-900">
                            {session.device.browser} on {session.device.platform}
                            {#if session.is_current_device}
                                <Badge variant="success" size="sm">This device</Badge>
                            {/if}
                        </p>
                        <p class="mt-1 text-gray-500">{session.ip_address} · Last active {session.last_active}</p>
                    </div>
                    {#if canRevoke && !session.is_current_device}
                        <Button variant="ghost" size="sm" onclick={() => ask(session)}>Log out</Button>
                    {/if}
                </li>
            {/each}
        </ul>
    </Card>
{:else}
    <Alert variant="info" title="Sessions cannot be listed">
        This page needs sessions in the database. Set <code>SESSION_DRIVER=database</code> in your .env file.
    </Alert>
{/if}

<Modal
    show={showModal}
    title={selected ? 'Log out session' : 'Log out other sessions'}
    size="sm"
    onclose={() => (showModal = false)}
>
    <form onsubmit={logout} class="space-y-5">
        <PasswordInput
            label="Password"
            name="password"
            hint="Enter your password to confirm."
            bind:value={form.password}
            error={form.errors.password}
            required
        />
        <div class="flex justify-end gap-3">
            <Button variant="secondary" onclick={() => (showModal = false)}>Cancel</Button>
            <Button type="submit" variant="danger" loading={form.processing}>Log out</Button>
        </div>
    </form>
</Modal>
