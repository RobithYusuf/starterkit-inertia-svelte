<script>
    import { Link } from '@inertiajs/svelte';

    let { href = null, icon = null, variant = 'default', disabled = false, children, ...rest } = $props();

    const variants = {
        default: 'text-gray-700 hover:bg-gray-100',
        danger: 'text-gray-700 hover:bg-red-50 hover:text-red-600',
    };

    let classes = $derived(
        `flex w-full items-center gap-3 px-4 py-2 text-left text-sm transition-colors disabled:cursor-not-allowed disabled:opacity-50 ${variants[variant]}`,
    );
</script>

{#snippet content()}
    {#if icon}
        <i class="{icon} w-4 text-center text-gray-400" aria-hidden="true"></i>
    {/if}
    {@render children?.()}
{/snippet}

{#if href && !disabled}
    <Link {href} class={classes} {...rest}>{@render content()}</Link>
{:else}
    <button type="button" class={classes} {disabled} {...rest}>{@render content()}</button>
{/if}
