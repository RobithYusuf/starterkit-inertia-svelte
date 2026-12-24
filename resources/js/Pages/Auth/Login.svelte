<script module>
    import AuthLayout from '@/Components/Layouts/AuthLayout.svelte';

    export const layout = [AuthLayout, { title: 'Welcome back', subtitle: 'Sign in to your account to continue' }];
</script>

<script>
    import { Link, page, useForm } from '@inertiajs/svelte';
    import Alert from '@/Components/UI/Alert.svelte';
    import Button from '@/Components/UI/Button.svelte';
    import Checkbox from '@/Components/UI/Form/Checkbox.svelte';
    import EmailInput from '@/Components/UI/Form/EmailInput.svelte';
    import PasswordInput from '@/Components/UI/Form/PasswordInput.svelte';

    let { status = null, canResetPassword = false } = $props();

    const form = useForm({ email: '', password: '', remember: false });

    function submit(event) {
        event.preventDefault();
        form.post('/login', { onFinish: () => form.reset('password') });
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
        autocomplete="username"
        required
    />

    <div>
        <PasswordInput
            label="Password"
            name="password"
            bind:value={form.password}
            error={form.errors.password}
            required
        />
        {#if canResetPassword}
            <p class="mt-2 text-right text-sm">
                <Link href="/forgot-password" class="font-medium text-primary-700 hover:underline">
                    Forgot password?
                </Link>
            </p>
        {/if}
    </div>

    <Checkbox name="remember" label="Keep me signed in" size="sm" bind:checked={form.remember} />

    <Button type="submit" size="lg" class="w-full" loading={form.processing}>Sign in</Button>
</form>

{#if page.props.app.features.registration}
    <p class="mt-6 border-t border-gray-100 pt-6 text-center text-sm text-gray-600">
        New here?
        <Link href="/register" class="font-medium text-primary-700 hover:underline">Create an account</Link>
    </p>
{/if}
