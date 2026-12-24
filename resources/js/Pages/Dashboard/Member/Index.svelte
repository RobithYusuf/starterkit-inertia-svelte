<script>
    import { Link, page } from '@inertiajs/svelte';
    import PageHeader from '@/Components/Dashboard/PageHeader.svelte';
    import Badge from '@/Components/UI/Badge.svelte';
    import Card from '@/Components/UI/Card.svelte';
    import { areaUrl, can, currentUser } from '@/Utils/auth.js';
    import { formatDate } from '@/Utils/formatters.js';

    // A starting point for your own application: replace the cards with your content.
    let { account } = $props();

    let twoFactor = $derived(page.props.app.features.twoFactor);

    let shortcuts = $derived(
        [
            { label: 'Edit profile', path: '/profile', icon: 'fas fa-user-edit', visible: can('profile.view') },
            {
                label: 'Two-factor authentication',
                path: '/profile/two-factor',
                icon: 'fas fa-shield-alt',
                visible: twoFactor && can('profile.edit'),
            },
            { label: 'Manage sessions', path: '/sessions', icon: 'fas fa-desktop', visible: can('sessions.view') },
        ].filter((shortcut) => shortcut.visible),
    );
</script>

{#snippet detail(label, content)}
    <div class="flex items-center justify-between gap-4 py-3 text-sm">
        <dt class="text-gray-600">{label}</dt>
        <dd class="text-right font-medium text-gray-900">{@render content()}</dd>
    </div>
{/snippet}

{#snippet state(enabled, on, off)}
    <Badge variant={enabled ? 'success' : 'warning'} size="sm">{enabled ? on : off}</Badge>
{/snippet}

<PageHeader title="Dashboard" description="Welcome back, {currentUser()?.name}!" />

<div class="grid items-start gap-4 lg:grid-cols-3">
    <Card title="Your account" padding="px-4 py-1" className="lg:col-span-2">
        <dl class="divide-y divide-gray-100">
            {#snippet memberSince()}{formatDate(account.created_at)}{/snippet}
            {#snippet roles()}{account.roles.join(', ') || '-'}{/snippet}
            {#snippet email()}{@render state(account.email_verified, 'Verified', 'Not verified')}{/snippet}
            {#snippet security()}{@render state(account.two_factor_enabled, 'Enabled', 'Disabled')}{/snippet}

            {@render detail('Member since', memberSince)}
            {@render detail('Role', roles)}
            {@render detail('Email address', email)}
            {#if twoFactor}
                {@render detail('Two-factor authentication', security)}
            {/if}
        </dl>
    </Card>

    {#if shortcuts.length > 0}
        <Card title="Quick actions" padding="p-2">
            <ul>
                {#each shortcuts as shortcut (shortcut.path)}
                    <li>
                        <Link
                            href={areaUrl(shortcut.path)}
                            class="flex items-center gap-3 rounded-lg p-3 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50"
                        >
                            <i class="{shortcut.icon} w-5 text-center text-gray-500" aria-hidden="true"></i>
                            <span class="flex-1">{shortcut.label}</span>
                            <i class="fas fa-chevron-right text-xs text-gray-400" aria-hidden="true"></i>
                        </Link>
                    </li>
                {/each}
            </ul>
        </Card>
    {/if}
</div>
