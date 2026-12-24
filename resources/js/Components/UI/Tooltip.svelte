<script>
    // Shown on hover and on keyboard focus. The text is also read by screen readers.
    const uid = $props.id();

    let { text = '', position = 'top', delay = 200, children } = $props();

    let show = $state(false);
    let timeout;

    const positions = {
        top: 'bottom-full left-1/2 mb-2 -translate-x-1/2',
        bottom: 'top-full left-1/2 mt-2 -translate-x-1/2',
        left: 'top-1/2 right-full mr-2 -translate-y-1/2',
        right: 'top-1/2 left-full ml-2 -translate-y-1/2',
    };

    const arrows = {
        top: 'top-full left-1/2 -translate-x-1/2 border-t-gray-900',
        bottom: 'bottom-full left-1/2 -translate-x-1/2 border-b-gray-900',
        left: 'top-1/2 left-full -translate-y-1/2 border-l-gray-900',
        right: 'top-1/2 right-full -translate-y-1/2 border-r-gray-900',
    };

    function open() {
        timeout = setTimeout(() => (show = true), delay);
    }

    function close() {
        clearTimeout(timeout);
        show = false;
    }

    $effect(() => () => clearTimeout(timeout));
</script>

<span
    class="relative inline-block"
    role="group"
    aria-describedby={text ? uid : undefined}
    onmouseenter={open}
    onmouseleave={close}
    onfocusin={open}
    onfocusout={close}
>
    {@render children?.()}

    {#if text}
        <span
            id={uid}
            role="tooltip"
            class={show
                ? `pointer-events-none absolute z-50 rounded bg-gray-900 px-2 py-1 text-xs whitespace-nowrap text-white shadow-lg ${positions[position]}`
                : 'sr-only'}
        >
            {text}
            <span class="absolute border-4 border-transparent {arrows[position]}" aria-hidden="true"></span>
        </span>
    {/if}
</span>
