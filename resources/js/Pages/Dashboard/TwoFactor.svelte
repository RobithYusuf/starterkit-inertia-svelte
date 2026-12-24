<script>
    import { router, useForm } from '@inertiajs/svelte';
    import PageHeader from '@/Components/Dashboard/PageHeader.svelte';
    import Alert from '@/Components/UI/Alert.svelte';
    import Button from '@/Components/UI/Button.svelte';
    import Card from '@/Components/UI/Card.svelte';
    import ConfirmModal from '@/Components/UI/ConfirmModal.svelte';
    import TextInput from '@/Components/UI/Form/TextInput.svelte';
    import { alertStore } from '@/Stores/alertStore.svelte.js';
    import { areaUrl } from '@/Utils/auth.js';

    let { enabled, pending, qrCode, secretKey, recoveryCodes } = $props();

    let processing = $state(false);
    let showDisable = $state(false);

    const form = useForm({ code: '' });

    let options = {
        preserveScroll: true,
        onStart: () => (processing = true),
        onFinish: () => {
            processing = false;
            showDisable = false;
        },
    };

    function confirm(event) {
        event.preventDefault();
        form.post('/user/confirmed-two-factor-authentication', {
            errorBag: 'confirmTwoFactorAuthentication',
            preserveScroll: true,
            onSuccess: () => alertStore.success('Two-factor authentication is enabled.'),
            onFinish: () => form.reset(),
        });
    }

    const enable = () => router.post('/user/two-factor-authentication', {}, options);
    const disable = () => router.delete('/user/two-factor-authentication', options);
    const regenerate = () => router.post('/user/two-factor-recovery-codes', {}, options);

    async function copyCodes() {
        try {
            await navigator.clipboard.writeText(recoveryCodes.join('\n'));
            alertStore.success('Recovery codes copied.');
        } catch {
            alertStore.error('Your browser did not allow copying. Please select the codes yourself.');
        }
    }
</script>

<PageHeader
    title="Two-factor authentication"
    description="Ask for a code from your phone when you sign in"
    breadcrumbs={[{ label: 'Profile', href: areaUrl('/profile') }, { label: 'Two-factor authentication' }]}
/>

<div class="max-w-3xl">
    {#if enabled}
        <Card title="Two-factor authentication is enabled" padding="p-5">
            <div class="space-y-5">
                <Alert variant="warning" title="Keep your recovery codes in a safe place">
                    They are the only way into your account when you lose your phone. Each code works once.
                </Alert>

                <ul class="grid gap-2 rounded-lg bg-gray-50 p-4 font-mono text-sm sm:grid-cols-2">
                    {#each recoveryCodes as code (code)}
                        <li>{code}</li>
                    {/each}
                </ul>

                <div class="flex flex-wrap gap-3">
                    <Button variant="secondary" icon="fas fa-copy" onclick={copyCodes}>Copy codes</Button>
                    <Button variant="secondary" icon="fas fa-sync" onclick={regenerate} disabled={processing}>
                        Create new codes
                    </Button>
                    <Button variant="danger" onclick={() => (showDisable = true)} disabled={processing}>Disable</Button>
                </div>
            </div>
        </Card>
    {:else if pending}
        <Card title="Finish the setup" padding="p-5">
            <ol class="list-inside list-decimal space-y-5 text-sm text-gray-700">
                <li>
                    Scan this QR code with your authenticator app, or enter the key by hand.
                    <div class="mt-3 flex flex-wrap items-center gap-5">
                        <img src={qrCode} alt="QR code for your authenticator app" class="size-48" />
                        <code class="rounded bg-gray-100 px-2 py-1 break-all text-gray-900">{secretKey}</code>
                    </div>
                </li>
                <li>
                    Enter the 6-digit code that the app shows.
                    <form onsubmit={confirm} class="mt-3 max-w-xs space-y-4">
                        <TextInput
                            name="code"
                            aria-label="Authentication code"
                            icon="fas fa-mobile-alt"
                            bind:value={form.code}
                            error={form.errors.code}
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            maxlength="6"
                            required
                        />
                        <div class="flex gap-3">
                            <Button type="submit" loading={form.processing}>Confirm</Button>
                            <Button variant="ghost" onclick={disable} disabled={processing}>Cancel</Button>
                        </div>
                    </form>
                </li>
            </ol>
        </Card>
    {:else}
        <Card title="Two-factor authentication is disabled" padding="p-5">
            <p class="mb-5 text-sm text-gray-600">
                You need an authenticator app on your phone, such as Google Authenticator, 1Password or Authy.
            </p>
            <Button icon="fas fa-shield-alt" onclick={enable} loading={processing}>Enable</Button>
        </Card>
    {/if}
</div>

<ConfirmModal
    show={showDisable}
    title="Disable two-factor authentication"
    message="Your account will only be protected by your password, and your recovery codes stop working."
    confirmLabel="Disable"
    confirmType="danger"
    isLoading={processing}
    onconfirm={disable}
    oncancel={() => (showDisable = false)}
/>
