<script>
    import { page } from '@inertiajs/svelte';

    // Sets the title of the browser tab.
    let { title = '' } = $props();
</script>

<svelte:head>
    <title>{title ? `${title} - ${page.props.app.name}` : page.props.app.name}</title>
</svelte:head>
