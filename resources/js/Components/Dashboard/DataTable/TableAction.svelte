<script>
    import { Link } from '@inertiajs/svelte';

    let { icon, label, href = null, variant = 'default', ...rest } = $props();

    const variants = {
        default: 'bg-gray-100 text-gray-600 hover:bg-gray-200',
        primary: 'bg-primary-50 text-primary-700 hover:bg-primary-100',
        danger: 'bg-red-50 text-red-600 hover:bg-red-100',
    };

    let classes = $derived(
        `inline-flex size-8 items-center justify-center rounded-lg text-sm transition-colors ${variants[variant] ?? variants.default}`,
    );
</script>

{#if href}
    <Link {href} class={classes} title={label} aria-label={label} {...rest}>
        <i class={icon} aria-hidden="true"></i>
    </Link>
{:else}
    <button type="button" class={classes} title={label} aria-label={label} {...rest}>
        <i class={icon} aria-hidden="true"></i>
    </button>
{/if}
