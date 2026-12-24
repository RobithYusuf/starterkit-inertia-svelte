<script>
    import { page } from '@inertiajs/svelte';
    import Logo from '@/Components/Shared/Logo.svelte';
    import AlertContainer from '@/Components/UI/AlertContainer.svelte';
    import Button from '@/Components/UI/Button.svelte';
    import { areaUrl, currentUser } from '@/Utils/auth.js';

    let { showNav = true, showFooter = true, children } = $props();
</script>

<AlertContainer />

<div class="flex min-h-screen flex-col bg-linear-to-br from-gray-50 via-white to-gray-100">
    {#if showNav}
        <header class="border-b border-gray-200 bg-white">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <Logo size="small" />
                <nav class="flex items-center gap-2 sm:gap-4">
                    {#if currentUser()}
                        <Button href={areaUrl('/dashboard')} size="sm" icon="fas fa-home">Dashboard</Button>
                    {:else}
                        <Button href="/login" variant="ghost" size="sm">Login</Button>
                        {#if page.props.app?.features.registration}
                            <Button href="/register" size="sm">Register</Button>
                        {/if}
                    {/if}
                </nav>
            </div>
        </header>
    {/if}

    <main class="flex-1">
        {@render children?.()}
    </main>

    {#if showFooter}
        <footer class="border-t border-gray-200 bg-white py-6 text-center text-sm text-gray-500">
            © {new Date().getFullYear()}
            {page.props.app.name}
        </footer>
    {/if}
</div>
