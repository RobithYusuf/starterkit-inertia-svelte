<script>
    // Shared by the create and edit pages.
    import Button from '@/Components/UI/Button.svelte';
    import Card from '@/Components/UI/Card.svelte';
    import EmailInput from '@/Components/UI/Form/EmailInput.svelte';
    import PasswordInput from '@/Components/UI/Form/PasswordInput.svelte';
    import RadioOption from '@/Components/UI/Form/RadioOption.svelte';
    import TextInput from '@/Components/UI/Form/TextInput.svelte';

    let { form, availableRoles, isNew = false, isSelf = false, onsubmit } = $props();

    function submit(event) {
        event.preventDefault();
        onsubmit();
    }
</script>

{#snippet error(message)}
    {#if message}
        <p class="mt-2 text-sm text-red-600">{message}</p>
    {/if}
{/snippet}

<Card padding="p-5 sm:p-6">
    <form onsubmit={submit} class="space-y-6">
        <div class="grid gap-4 md:grid-cols-2">
            <TextInput
                label="Full Name"
                name="name"
                icon="fas fa-user"
                bind:value={form.name}
                error={form.errors.name}
                autocomplete="off"
                maxlength="255"
                required
            />
            <EmailInput
                label="Email Address"
                name="email"
                bind:value={form.email}
                error={form.errors.email}
                autocomplete="off"
                required
            />
            <PasswordInput
                label={isNew ? 'Password' : 'New Password'}
                name="password"
                bind:value={form.password}
                error={form.errors.password}
                hint={isNew ? '' : 'Leave empty to keep the current password.'}
                autocomplete="new-password"
                required={isNew}
            />
            <PasswordInput
                label="Confirm Password"
                name="password_confirmation"
                bind:value={form.password_confirmation}
                error={form.errors.password_confirmation}
                autocomplete="new-password"
                required={isNew || form.password !== ''}
            />
        </div>

        {#if isSelf}
            <p class="text-sm text-gray-500">You cannot change your own role or status.</p>
        {:else}
            <fieldset>
                <legend class="mb-2 text-sm font-medium text-gray-700">Role</legend>
                <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                    {#each availableRoles as role (role)}
                        <RadioOption name="role" value={role} title={role} bind:groupValue={form.role} />
                    {/each}
                </div>
                {@render error(form.errors.role)}
            </fieldset>

            <fieldset>
                <legend class="mb-2 text-sm font-medium text-gray-700">Status</legend>
                <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                    <RadioOption
                        name="is_active"
                        value={true}
                        title="Active"
                        description="The user can sign in"
                        variant="success"
                        bind:groupValue={form.is_active}
                    />
                    <RadioOption
                        name="is_active"
                        value={false}
                        title="Inactive"
                        description="The user is signed out and cannot sign in"
                        variant="danger"
                        bind:groupValue={form.is_active}
                    />
                </div>
                {@render error(form.errors.is_active)}
            </fieldset>
        {/if}

        <div class="flex justify-end gap-3 border-t border-gray-200 pt-5">
            <Button href="/admin/users" variant="secondary">Cancel</Button>
            <Button type="submit" icon="fas fa-save" loading={form.processing}>
                {isNew ? 'Create user' : 'Save changes'}
            </Button>
        </div>
    </form>
</Card>
