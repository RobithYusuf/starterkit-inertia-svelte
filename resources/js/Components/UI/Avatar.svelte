<script>
    let {
        src = null,
        name = '',
        size = 'md',
        variant = 'circle',
        status = null,
        showBorder = false,
        className = '',
    } = $props();

    const sizes = {
        xs: { box: 'size-6 text-xs', status: 'size-1.5' },
        sm: { box: 'size-8 text-sm', status: 'size-2' },
        md: { box: 'size-10 text-sm', status: 'size-2.5' },
        lg: { box: 'size-12 text-base', status: 'size-3' },
        xl: { box: 'size-16 text-lg', status: 'size-4' },
        '2xl': { box: 'size-20 text-xl', status: 'size-5' },
    };

    const variants = {
        circle: 'rounded-full',
        rounded: 'rounded-lg',
        square: 'rounded-none',
    };

    const statusColors = {
        online: 'bg-green-500',
        offline: 'bg-gray-400',
        busy: 'bg-red-500',
        away: 'bg-yellow-500',
    };

    let initials = $derived.by(() => {
        const words = name.trim().split(/\s+/);
        const letters = words.length > 1 ? [words[0], words.at(-1)] : words;

        return letters.map((word) => word.charAt(0).toUpperCase()).join('') || '?';
    });

    let shape = $derived(`${sizes[size].box} ${variants[variant]} ${showBorder ? 'ring-2 ring-white' : ''}`);
</script>

<span class="relative inline-flex shrink-0 {className}">
    {#if src}
        <img {src} alt={name} class="object-cover {shape}" />
    {:else}
        <span
            class="flex items-center justify-center bg-primary-100 font-medium text-primary-700 {shape}"
            aria-hidden="true"
        >
            {initials}
        </span>
    {/if}

    {#if status}
        <span
            class="absolute right-0 bottom-0 rounded-full ring-2 ring-white {statusColors[status]} {sizes[size].status}"
            role="img"
            aria-label={status}
        ></span>
    {/if}
</span>
