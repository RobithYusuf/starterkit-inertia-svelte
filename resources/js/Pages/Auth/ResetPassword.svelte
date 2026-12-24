<script module>
    import AuthLayout from '@/Components/Layouts/AuthLayout.svelte';

    export const layout = [AuthLayout, { title: 'Reset your password', subtitle: 'Choose a new password below' }];
</script>

<script>
    import { useForm } from '@inertiajs/svelte';
    import Button from '@/Components/UI/Button.svelte';
    import EmailInput from '@/Components/UI/Form/EmailInput.svelte';
    import PasswordInput from '@/Components/UI/Form/PasswordInput.svelte';

    let { token, email } = $props();

    const form = useForm(() => ({ token, email, password: '', password_confirmation: '' }));

    function submit(event) {
        event.preventDefault();
        form.post('/reset-password', { onFinish: () => form.reset('password', 'password_confirmation') });
    }
</script>

<form onsubmit={submit} class="space-y-5">
    <EmailInput
        label="Email Address"
        name="email"
        bind:value={form.email}
        error={form.errors.email}
        autocomplete="username"
        readonly
    />

    <PasswordInput
        label="New Password"
        name="password"
        bind:value={form.password}
        error={form.errors.password}
        autocomplete="new-password"
        showStrength
        required
    />

    <PasswordInput
        label="Confirm New Password"
        name="password_confirmation"
        bind:value={form.password_confirmation}
        error={form.errors.password_confirmation}
        autocomplete="new-password"
        required
    />

    <Button type="submit" size="lg" class="w-full" icon="fas fa-key" loading={form.processing}>Reset password</Button>
</form>
