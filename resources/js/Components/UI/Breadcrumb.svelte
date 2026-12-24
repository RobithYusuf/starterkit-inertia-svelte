<script>
    import { Link } from '@inertiajs/svelte';

    let { items = [], separator = 'chevron', class: className = '' } = $props();
</script>

<nav class={className} aria-label="Breadcrumb">
    <ol class="flex flex-wrap items-center gap-2 text-sm font-medium">
        {#each items as item, index (index)}
            <li class="flex items-center gap-2">
                {#if index > 0}
                    <span class="text-xs text-gray-400" aria-hidden="true">
                        {#if separator === 'chevron'}<i class="fas fa-chevron-right"></i>{:else}{separator}{/if}
                    </span>
                {/if}

                {#if item.href && index < items.length - 1}
                    <Link href={item.href} class="text-gray-700 transition-colors hover:text-primary-600">
                        {#if item.icon}<i class="{item.icon} mr-1" aria-hidden="true"></i>{/if}
                        {item.label}
                    </Link>
                {:else}
                    <span class="text-gray-500" aria-current={index === items.length - 1 ? 'page' : undefined}>
                        {#if item.icon}<i class="{item.icon} mr-1" aria-hidden="true"></i>{/if}
                        {item.label}
                    </span>
                {/if}
            </li>
        {/each}
    </ol>
</nav>
