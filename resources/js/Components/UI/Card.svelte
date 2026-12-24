<script>
    let {
        title = '',
        subtitle = '',
        padding = 'p-4',
        margin = '',
        shadow = 'shadow-sm',
        rounded = 'rounded-lg',
        border = 'border border-gray-200',
        background = 'bg-white',
        className = '',
        actions,
        children,
    } = $props();
</script>

<section class="{background} {rounded} {shadow} {margin} {border} {className}">
    {#if title}
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-4 py-3">
            <div>
                <h2 class="font-semibold text-gray-900">{title}</h2>
                {#if subtitle}
                    <p class="mt-0.5 text-sm text-gray-500">{subtitle}</p>
                {/if}
            </div>
            {@render actions?.()}
        </div>
    {/if}
    <div class={padding}>
        {@render children?.()}
    </div>
</section>
