<script>
    import { router } from '@inertiajs/svelte';
    import Sidebar from '@/Components/Dashboard/Sidebar.svelte';
    import AlertContainer from '@/Components/UI/AlertContainer.svelte';
    import Avatar from '@/Components/UI/Avatar.svelte';
    import Dropdown from '@/Components/UI/Dropdown.svelte';
    import DropdownItem from '@/Components/UI/DropdownItem.svelte';
    import { areaUrl, can, currentUser } from '@/Utils/auth.js';

    const COLLAPSED_KEY = 'sidebarCollapsed';

    let { children } = $props();

    let user = $derived(currentUser());
    let sidebarOpen = $state(false);

    // Collapsed on tablets, until the user decides otherwise.
    let sidebarCollapsed = $state(
        localStorage.getItem(COLLAPSED_KEY)
            ? localStorage.getItem(COLLAPSED_KEY) === 'true'
            : window.matchMedia('(max-width: 1023px)').matches,
    );

    function toggleCollapsed() {
        sidebarCollapsed = !sidebarCollapsed;
        localStorage.setItem(COLLAPSED_KEY, sidebarCollapsed);
    }
</script>

{#snippet menuButton(label, onclick, visibility, expanded)}
    <button
        type="button"
        {onclick}
        class="rounded-lg p-2 text-gray-600 transition-colors hover:bg-gray-100 {visibility}"
        aria-label={label}
        aria-controls="sidebar"
        aria-expanded={expanded}
    >
        <i class="fas fa-bars text-lg" aria-hidden="true"></i>
    </button>
{/snippet}

<AlertContainer />

<div class="min-h-screen bg-gray-50">
    <Sidebar bind:open={sidebarOpen} collapsed={sidebarCollapsed} />

    <div class="transition-[padding] duration-300 {sidebarCollapsed ? 'md:pl-16' : 'md:pl-64'}">
        <header
            class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-gray-200 bg-white px-3 sm:px-4 lg:px-6"
        >
            {@render menuButton('Open menu', () => (sidebarOpen = true), 'md:hidden', sidebarOpen)}
            {@render menuButton(
                sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar',
                toggleCollapsed,
                'max-md:hidden',
                !sidebarCollapsed,
            )}

            {#if user}
                <Dropdown align="right" width="w-56">
                    {#snippet trigger({ open })}
                        <button
                            type="button"
                            class="flex items-center gap-3 rounded-lg p-2 transition-colors hover:bg-gray-100"
                            aria-expanded={open}
                            aria-label="Account menu"
                        >
                            <Avatar name={user.name} src={user.avatar} size="sm" />
                            <span class="hidden max-w-40 truncate text-sm font-medium text-gray-700 sm:block">
                                {user.name}
                            </span>
                            <i
                                class="fas fa-chevron-down text-xs text-gray-500 transition-transform {open
                                    ? 'rotate-180'
                                    : ''}"
                                aria-hidden="true"
                            ></i>
                        </button>
                    {/snippet}

                    <div class="border-b border-gray-200 px-4 py-2 text-sm">
                        <p class="truncate font-medium text-gray-900">{user.name}</p>
                        <p class="truncate text-xs text-gray-500">{user.email}</p>
                    </div>
                    {#if can('profile.view')}
                        <DropdownItem href={areaUrl('/profile')} icon="fas fa-user-circle">Profile</DropdownItem>
                    {/if}
                    {#if can('sessions.view')}
                        <DropdownItem href={areaUrl('/sessions')} icon="fas fa-desktop">Sessions</DropdownItem>
                    {/if}
                    <DropdownItem onclick={() => router.post('/logout')} icon="fas fa-sign-out-alt" variant="danger">
                        Logout
                    </DropdownItem>
                </Dropdown>
            {/if}
        </header>

        <main class="p-3 sm:p-4 lg:p-6">
            {@render children?.()}
        </main>
    </div>
</div>
