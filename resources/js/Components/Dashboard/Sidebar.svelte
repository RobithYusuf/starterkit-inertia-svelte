<script>
    import { Link, page, router } from '@inertiajs/svelte';
    import Logo from '@/Components/Shared/Logo.svelte';
    import { navigation } from '@/navigation.js';
    import { areaUrl, can } from '@/Utils/auth.js';

    // "open" is the drawer on small screens, "collapsed" the icon-only sidebar on larger ones.
    let { open = $bindable(false), collapsed = false } = $props();

    let path = $derived(page.url.split('?')[0]);
    let groups = $derived(navigation());

    // Hides an element of the collapsed sidebar. The drawer is never collapsed.
    let hidden = $derived(collapsed ? 'md:hidden' : '');

    const isActive = (href) => path === href || path.startsWith(`${href}/`);
</script>

<svelte:window onkeydown={(event) => event.key === 'Escape' && (open = false)} />

<aside
    id="sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-gray-200 bg-white transition-all duration-300 md:z-30
        {open ? '' : 'max-md:invisible max-md:-translate-x-full'}
        {collapsed ? 'md:w-16' : ''}"
>
    <div class="flex h-16 items-center justify-between border-b border-gray-200 px-4 {collapsed ? 'md:px-3' : ''}">
        <div class={hidden}>
            <Logo
                href={areaUrl('/dashboard')}
                showTagline
                tagline={can('dashboard.admin') ? 'Admin Panel' : 'Member Area'}
            />
        </div>
        {#if collapsed}
            <div class="max-md:hidden">
                <Logo href={areaUrl('/dashboard')} showText={false} />
            </div>
        {/if}

        <button
            type="button"
            onclick={() => (open = false)}
            class="rounded-lg p-2 text-gray-600 transition-colors hover:bg-gray-100 md:hidden"
            aria-label="Close menu"
        >
            <i class="fas fa-times text-lg" aria-hidden="true"></i>
        </button>
    </div>

    <nav class="flex-1 space-y-4 overflow-y-auto px-3 py-4 {collapsed ? 'md:px-2' : ''}" aria-label="Main">
        {#each groups as group (group.name)}
            <div>
                <p class="mb-2 px-3 text-xs font-semibold tracking-wider text-gray-500 uppercase {hidden}">
                    {group.name}
                </p>
                <ul class="space-y-1">
                    {#each group.items as item (item.href)}
                        {const active = $derived(isActive(item.href))}
                        <li>
                            <Link
                                href={item.href}
                                onclick={() => (open = false)}
                                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors
                                    {collapsed ? 'md:justify-center' : ''}
                                    {active
                                    ? 'bg-primary-50 text-primary-700'
                                    : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900'}"
                                aria-current={active ? 'page' : undefined}
                                aria-label={item.name}
                                title={collapsed ? item.name : undefined}
                            >
                                <i
                                    class="{item.icon} w-5 text-center {active ? 'text-primary-600' : 'text-gray-400'}"
                                    aria-hidden="true"
                                ></i>
                                <span class={hidden}>{item.name}</span>
                            </Link>
                        </li>
                    {/each}
                </ul>
            </div>
        {/each}
    </nav>

    <div class="border-t border-gray-200 p-3 {collapsed ? 'md:px-2' : ''}">
        <button
            type="button"
            onclick={() => router.post('/logout')}
            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm text-gray-700 transition-colors hover:bg-red-50 hover:text-red-600
                {collapsed ? 'md:justify-center' : ''}"
            aria-label="Logout"
            title={collapsed ? 'Logout' : undefined}
        >
            <i class="fas fa-sign-out-alt w-5 text-center text-gray-400" aria-hidden="true"></i>
            <span class={hidden}>Logout</span>
        </button>
    </div>
</aside>

{#if open}
    <!-- The close button and Escape are the keyboard alternatives. -->
    <!-- svelte-ignore a11y_click_events_have_key_events -->
    <!-- svelte-ignore a11y_no_static_element_interactions -->
    <div class="fixed inset-0 z-30 bg-black/50 md:hidden" onclick={() => (open = false)}></div>
{/if}
