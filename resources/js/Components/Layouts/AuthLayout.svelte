<script>
    import { page } from '@inertiajs/svelte';
    import Logo from '@/Components/Shared/Logo.svelte';
    import PageTitle from '@/Components/Shared/PageTitle.svelte';
    import AlertContainer from '@/Components/UI/AlertContainer.svelte';

    let { title = '', subtitle = '', children } = $props();

    let links = $derived(page.props.app.links ?? {});
</script>

<PageTitle {title} />
<AlertContainer />

<div
    class="relative flex min-h-screen items-center justify-center overflow-hidden bg-linear-to-br from-primary-50 via-white to-primary-100 px-4 py-12"
>
    <div class="absolute inset-0 opacity-30 mix-blend-multiply blur-3xl" aria-hidden="true">
        <div class="blob absolute -top-40 -right-40 size-80 rounded-full bg-primary-200"></div>
        <div class="blob absolute -bottom-40 -left-40 size-80 rounded-full bg-primary-300 [animation-delay:2s]"></div>
    </div>

    <main class="page-enter relative w-full max-w-md">
        <div class="mb-8 flex justify-center">
            <Logo size="large" showTagline />
        </div>

        <div class="rounded-2xl border border-gray-100 bg-white/95 p-5 shadow-xl backdrop-blur-sm sm:p-6">
            {#if title}
                <div class="mb-6 text-center">
                    <h1 class="text-2xl font-bold text-gray-900">{title}</h1>
                    {#if subtitle}
                        <p class="mt-2 text-gray-600">{subtitle}</p>
                    {/if}
                </div>
            {/if}

            {@render children?.()}
        </div>

        <!-- Set APP_TERMS_URL, APP_PRIVACY_URL and APP_SUPPORT_URL to show these links. -->
        <footer class="mt-8 flex justify-center gap-4 text-xs font-medium text-primary-700">
            {#each [['Terms of Service', links.terms], ['Privacy Policy', links.privacy], ['Support', links.support]] as [label, href] (label)}
                {#if href}
                    <a {href} class="hover:underline">{label}</a>
                {/if}
            {/each}
        </footer>
    </main>
</div>

<style>
    .blob {
        animation: blob 7s infinite;
    }

    @keyframes blob {
        33% {
            transform: translate(30px, -50px) scale(1.1);
        }
        66% {
            transform: translate(-20px, 20px) scale(0.9);
        }
    }
</style>
