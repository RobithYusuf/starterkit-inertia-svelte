<script module>
    import AuthLayout from '@/Components/Layouts/AuthLayout.svelte';

    export const layout = [
        AuthLayout,
        {
            title: 'Confirm your password',
            subtitle: 'This is a secure area. Please confirm your password to continue.',
        },
    ];
</script>

<script>
    import { useForm } from '@inertiajs/svelte';
    import Button from '@/Components/UI/Button.svelte';
    import PasswordInput from '@/Components/UI/Form/PasswordInput.svelte';

    const form = useForm({ password: '' });

    function submit(event) {
        event.preventDefault();
        form.post('/user/confirm-password', { onFinish: () => form.reset() });
    }
</script>

<form onsubmit={submit} class="space-y-5">
    <PasswordInput label="Password" name="password" bind:value={form.password} error={form.errors.password} required />

    <Button type="submit" size="lg" class="w-full" loading={form.processing}>Confirm</Button>
</form>
