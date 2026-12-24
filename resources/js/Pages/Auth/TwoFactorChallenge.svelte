<script module>
    import AuthLayout from '@/Components/Layouts/AuthLayout.svelte';

    export const layout = [
        AuthLayout,
        { title: 'Two-factor authentication', subtitle: 'Confirm that it is really you to finish signing in' },
    ];
</script>

<script>
    import { Link, useForm } from '@inertiajs/svelte';
    import Button from '@/Components/UI/Button.svelte';
    import TextInput from '@/Components/UI/Form/TextInput.svelte';

    let useRecoveryCode = $state(false);

    const form = useForm({ code: '', recovery_code: '' });

    function submit(event) {
        event.preventDefault();
        form.transform(({ code, recovery_code }) => (useRecoveryCode ? { recovery_code } : { code })).post(
            '/two-factor-challenge',
            { onError: () => form.reset() },
        );
    }

    function toggleMethod() {
        useRecoveryCode = !useRecoveryCode;
        form.resetAndClearErrors();
    }
</script>

<form onsubmit={submit} class="space-y-5">
    {#if useRecoveryCode}
        <TextInput
            label="Recovery code"
            name="recovery_code"
            icon="fas fa-key"
            hint="Enter one of the recovery codes you saved. Each code works once."
            bind:value={form.recovery_code}
            error={form.errors.recovery_code}
            autocomplete="off"
            required
        />
    {:else}
        <TextInput
            label="Authentication code"
            name="code"
            icon="fas fa-mobile-alt"
            hint="Enter the 6-digit code from your authenticator app."
            bind:value={form.code}
            error={form.errors.code}
            inputmode="numeric"
            autocomplete="one-time-code"
            maxlength="6"
            required
        />
    {/if}

    <Button type="submit" size="lg" class="w-full" loading={form.processing}>Continue</Button>
</form>

<div class="mt-6 flex flex-wrap justify-between gap-2 border-t border-gray-100 pt-6 text-sm font-medium">
    <Link href="/login" class="text-gray-600 hover:text-gray-900">Back to login</Link>
    <button type="button" onclick={toggleMethod} class="text-primary-700 hover:underline">
        {useRecoveryCode ? 'Use an authentication code' : 'Use a recovery code'}
    </button>
</div>
