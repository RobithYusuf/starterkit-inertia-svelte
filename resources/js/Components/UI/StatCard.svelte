<script>
    let {
        label = '',
        value = '',
        change = null,
        changeType = 'neutral',
        changeLabel = '',
        icon = null,
        trend = null,
        loading = false,
    } = $props();

    const changeColors = {
        positive: 'bg-green-50 text-green-700',
        negative: 'bg-red-50 text-red-700',
        neutral: 'bg-gray-100 text-gray-700',
    };

    const trendIcons = {
        up: 'fas fa-arrow-up',
        down: 'fas fa-arrow-down',
        flat: 'fas fa-minus',
    };
</script>

<div class="flex items-start justify-between gap-4 rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
    <div class="min-w-0">
        <p class="text-sm font-medium text-gray-500">{label}</p>

        {#if loading}
            <div class="mt-2 h-8 w-24 animate-pulse rounded bg-gray-200"></div>
        {:else}
            <p class="mt-1 text-3xl font-semibold text-gray-900">{value}</p>
        {/if}

        {#if (change !== null || changeLabel) && !loading}
            <p class="mt-2 flex flex-wrap items-center gap-2 text-xs text-gray-500">
                {#if change !== null}
                    <span
                        class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 font-medium {changeColors[
                            changeType
                        ]}"
                    >
                        {#if trend}<i class="{trendIcons[trend]} text-[10px]" aria-hidden="true"></i>{/if}
                        {change}
                    </span>
                {/if}
                {changeLabel}
            </p>
        {/if}
    </div>

    {#if icon}
        <div class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-primary-600">
            <i class="{icon} text-lg" aria-hidden="true"></i>
        </div>
    {/if}
</div>
