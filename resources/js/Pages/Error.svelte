<script module>
    export { default as layout } from '@/Components/Layouts/GuestLayout.svelte';
</script>

<script>
    import PageTitle from '@/Components/Shared/PageTitle.svelte';
    import Button from '@/Components/UI/Button.svelte';

    let { status } = $props();

    const errors = {
        403: ['Forbidden', 'You do not have permission to access this page.'],
        404: ['Page not found', 'The page you are looking for could not be found.'],
        429: ['Too many requests', 'You are going a bit too fast. Please wait a moment and try again.'],
        500: ['Server error', 'Something went wrong on our side. Please try again later.'],
        503: ['Service unavailable', 'We are doing some maintenance. Please check back soon.'],
    };

    let [title, message] = $derived(errors[status] ?? ['Something went wrong', 'An unexpected error occurred.']);
</script>

<PageTitle {title} />

<div class="mx-auto flex min-h-[70vh] max-w-md flex-col items-center justify-center px-4 py-12 text-center">
    <p class="text-8xl leading-none font-bold text-primary-200 sm:text-9xl">{status}</p>
    <h1 class="mt-6 text-2xl font-bold text-gray-900 sm:text-3xl">{title}</h1>
    <p class="mt-3 text-gray-600">{message}</p>

    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <Button href="/" icon="fas fa-home">Go to homepage</Button>
        <Button variant="ghost" icon="fas fa-arrow-left" onclick={() => window.history.back()}>Go back</Button>
    </div>
</div>
