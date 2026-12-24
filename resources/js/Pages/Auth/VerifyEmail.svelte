<script module>
    import AuthLayout from '@/Components/Layouts/AuthLayout.svelte';

    export const layout = [
        AuthLayout,
        { title: 'Verify your email', subtitle: 'One more step before you can continue' },
    ];
</script>

<script>
    import { router, useForm } from '@inertiajs/svelte';
    import Alert from '@/Components/UI/Alert.svelte';
    import Button from '@/Components/UI/Button.svelte';
    import { currentUser } from '@/Utils/auth.js';

    let { status = null } = $props();

    const form = useForm({});
</script>

<div class="space-y-6 text-center text-gray-600">
    {#if status === 'verification-link-sent'}
        <Alert variant="success" message="A new verification link has been sent to your email address." />
    {/if}

    <p>
        Click the link we sent to <span class="font-medium break-all text-gray-900">{currentUser()?.email}</span>. If
        you did not receive the email, we will gladly send you another.
    </p>

    <div class="flex flex-col gap-3">
        <Button
            size="lg"
            icon="fas fa-paper-plane"
            loading={form.processing}
            onclick={() => form.post('/email/verification-notification')}
        >
            Resend verification email
        </Button>
        <Button variant="ghost" onclick={() => router.post('/logout')}>Log out</Button>
    </div>
</div>
