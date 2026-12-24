<script>
    import Button from './Button.svelte';

    let {
        icon = 'fas fa-inbox',
        title = 'No data found',
        description = '',
        actionLabel = null,
        actionHref = null,
        actionIcon = 'fas fa-plus',
        onaction = null,
    } = $props();
</script>

<div class="px-4 py-12 text-center">
    <div class="mx-auto mb-4 flex size-16 items-center justify-center rounded-full bg-gray-100">
        <i class="{icon} text-2xl text-gray-400" aria-hidden="true"></i>
    </div>

    <p class="text-lg font-medium text-gray-900">{title}</p>

    {#if description}
        <p class="mx-auto mt-1 max-w-sm text-sm text-gray-500">{description}</p>
    {/if}

    {#if actionLabel && (actionHref || onaction)}
        <Button href={actionHref} onclick={onaction} icon={actionIcon} class="mt-6">{actionLabel}</Button>
    {/if}
</div>
