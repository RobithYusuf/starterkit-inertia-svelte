<script>
    import PageTitle from '@/Components/Shared/PageTitle.svelte';
    import Breadcrumb from '@/Components/UI/Breadcrumb.svelte';
    import { areaUrl } from '@/Utils/auth.js';

    // "breadcrumbs" are the pages after the dashboard. "actions" is a snippet with buttons.
    let { title, description = '', breadcrumbs = [], actions } = $props();

    let items = $derived([{ label: 'Dashboard', href: areaUrl('/dashboard'), icon: 'fas fa-home' }, ...breadcrumbs]);
</script>

<PageTitle {title} />

<div class="mb-6">
    {#if breadcrumbs.length > 0}
        <Breadcrumb {items} class="mb-3" />
    {/if}

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{title}</h1>
            {#if description}
                <p class="mt-1 text-sm text-gray-600">{description}</p>
            {/if}
        </div>

        {#if actions}
            <div class="flex flex-wrap gap-3">
                {@render actions()}
            </div>
        {/if}
    </div>
</div>
