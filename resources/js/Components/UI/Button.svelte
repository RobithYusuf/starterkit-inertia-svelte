<script>
    import { Link } from '@inertiajs/svelte';

    let {
        type = 'button',
        variant = 'primary',
        size = 'md',
        disabled = false,
        loading = false,
        icon = null,
        iconPosition = 'left',
        href = null,
        external = false,
        class: className = '',
        children,
        ...rest
    } = $props();

    const variants = {
        primary:
            'bg-linear-to-r from-primary-600 to-primary-700 text-white shadow-sm hover:from-primary-700 hover:to-primary-800',
        secondary: 'border border-gray-300 bg-white text-gray-700 hover:border-gray-400 hover:bg-gray-50',
        success:
            'bg-linear-to-r from-emerald-600 to-emerald-700 text-white shadow-sm hover:from-emerald-700 hover:to-emerald-800',
        danger: 'bg-linear-to-r from-red-600 to-red-700 text-white shadow-sm hover:from-red-700 hover:to-red-800',
        ghost: 'border border-gray-200 bg-transparent text-gray-700 hover:border-gray-300 hover:bg-gray-50',
    };

    const sizes = {
        sm: 'px-3 py-1.5 text-sm',
        md: 'px-4 py-2 text-sm',
        lg: 'px-5 py-2.5 text-base',
    };

    // A loading button cannot be submitted twice.
    let isDisabled = $derived(disabled || loading);

    let classes = $derived(
        [
            'inline-flex items-center justify-center gap-2 rounded-lg font-medium transition-colors select-none',
            'disabled:pointer-events-none disabled:opacity-50',
            variants[variant] ?? variants.primary,
            sizes[size] ?? sizes.md,
            className,
        ].join(' '),
    );
</script>

{#snippet content()}
    {#if loading}
        <i class="fas fa-spinner fa-spin" aria-hidden="true"></i>
    {:else if icon && iconPosition === 'left'}
        <i class={icon} aria-hidden="true"></i>
    {/if}
    {@render children?.()}
    {#if icon && iconPosition === 'right' && !loading}
        <i class={icon} aria-hidden="true"></i>
    {/if}
{/snippet}

{#if href && !isDisabled && external}
    <a {href} class={classes} target="_blank" rel="noopener noreferrer" {...rest}>{@render content()}</a>
{:else if href && !isDisabled}
    <Link {href} class={classes} {...rest}>{@render content()}</Link>
{:else}
    <button {type} class={classes} disabled={isDisabled} {...rest}>{@render content()}</button>
{/if}
