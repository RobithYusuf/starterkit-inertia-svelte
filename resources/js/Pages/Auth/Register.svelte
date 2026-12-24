<script module>
    import AuthLayout from '@/Components/Layouts/AuthLayout.svelte';

    export const layout = [AuthLayout, { title: 'Create your account', subtitle: 'Join us and start your journey' }];
</script>

<script>
    import { Link, page, useForm } from '@inertiajs/svelte';
    import Button from '@/Components/UI/Button.svelte';
    import EmailInput from '@/Components/UI/Form/EmailInput.svelte';
    import PasswordInput from '@/Components/UI/Form/PasswordInput.svelte';
    import TextInput from '@/Components/UI/Form/TextInput.svelte';

    let links = $derived(page.props.app.links);

    const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });

    function submit(event) {
        event.preventDefault();
        form.post('/register', { onFinish: () => form.reset('password', 'password_confirmation') });
    }
</script>

<form onsubmit={submit} class="space-y-5">
    <TextInput
        label="Full Name"
        name="name"
        icon="fas fa-user"
        placeholder="John Doe"
        bind:value={form.name}
        error={form.errors.name}
        autocomplete="name"
        maxlength="255"
        required
    />

    <EmailInput
        label="Email Address"
        name="email"
        bind:value={form.email}
        error={form.errors.email}
        autocomplete="username"
        required
    />

    <PasswordInput
        label="Password"
        name="password"
        bind:value={form.password}
        error={form.errors.password}
        autocomplete="new-password"
        showStrength
        required
    />

    <PasswordInput
        label="Confirm Password"
        name="password_confirmation"
        bind:value={form.password_confirmation}
        error={form.errors.password_confirmation}
        autocomplete="new-password"
        required
    />

    {#if links.terms || links.privacy}
        <p class="text-sm text-gray-600">
            By creating an account you agree to our
            {#if links.terms}<a href={links.terms} class="font-medium text-primary-700 hover:underline">
                    Terms of Service
                </a>{/if}{#if links.terms && links.privacy}
                and
            {/if}{#if links.privacy}<a href={links.privacy} class="font-medium text-primary-700 hover:underline">
                    Privacy Policy
                </a>{/if}.
        </p>
    {/if}

    <Button type="submit" size="lg" class="w-full" loading={form.processing}>Create account</Button>
</form>

<p class="mt-6 border-t border-gray-100 pt-6 text-center text-sm text-gray-600">
    Already have an account?
    <Link href="/login" class="font-medium text-primary-700 hover:underline">Sign in</Link>
</p>
