<script>
    let {
        variant = 'info',
        title = '',
        message = '',
        icon = null,
        dismissible = false,
        onclose = () => {},
        children,
    } = $props();

    let visible = $state(true);

    const variants = {
        info: { box: 'border-blue-200 bg-blue-50 text-blue-800', icon: 'fas fa-info-circle' },
        success: { box: 'border-green-200 bg-green-50 text-green-800', icon: 'fas fa-check-circle' },
        warning: { box: 'border-yellow-200 bg-yellow-50 text-yellow-800', icon: 'fas fa-exclamation-triangle' },
        danger: { box: 'border-red-200 bg-red-50 text-red-800', icon: 'fas fa-times-circle' },
    };

    let style = $derived(variants[variant] ?? variants.info);

    function close() {
        visible = false;
        onclose();
    }
</script>

{#if visible}
    <div class="flex gap-3 rounded-lg border p-4 text-sm {style.box}" role={variant === 'danger' ? 'alert' : 'status'}>
        <i class="{icon ?? style.icon} mt-0.5 opacity-70" aria-hidden="true"></i>

        <div class="min-w-0 flex-1 space-y-1">
            {#if title}
                <p class="font-medium">{title}</p>
            {/if}
            {#if message}
                <p>{message}</p>
            {/if}
            {@render children?.()}
        </div>

        {#if dismissible}
            <button
                type="button"
                onclick={close}
                class="-m-1.5 self-start rounded-lg p-1.5 transition-colors hover:bg-black/5"
                aria-label="Dismiss"
            >
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        {/if}
    </div>
{/if}
