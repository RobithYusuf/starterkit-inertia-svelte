<script module>
    import AuthLayout from '@/Components/Layouts/AuthLayout.svelte';

    export const layout = [
        AuthLayout,
        { title: 'Forgot password?', subtitle: "No worries, we'll send you a link to reset it" },
    ];
</script>

<script>
    import { Link, useForm } from '@inertiajs/svelte';
    import Alert from '@/Components/UI/Alert.svelte';
    import Button from '@/Components/UI/Button.svelte';
    import EmailInput from '@/Components/UI/Form/EmailInput.svelte';

    let { status = null } = $props();

    const form = useForm({ email: '' });

    function submit(event) {
        event.preventDefault();
        form.post('/forgot-password');
    }
</script>

{#if status}
    <div class="mb-6"><Alert variant="success" message={status} /></div>
{/if}

<form onsubmit={submit} class="space-y-5">
    <EmailInput
        label="Email Address"
        name="email"
        bind:value={form.email}
        error={form.errors.email}
        hint="Check your spam folder if the email does not arrive."
        required
    />

    <Button type="submit" size="lg" class="w-full" icon="fas fa-paper-plane" loading={form.processing}>
        Send reset link
    </Button>
</form>

<p class="mt-6 border-t border-gray-100 pt-6 text-center text-sm">
    <Link href="/login" class="font-medium text-gray-600 hover:text-gray-900">
        <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i> Back to login
    </Link>
</p>
