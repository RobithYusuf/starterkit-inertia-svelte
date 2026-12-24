<script>
    let {
        checked = $bindable(false),
        disabled = false,
        size = 'md',
        label = '',
        labelPosition = 'right',
        onchange = () => {},
        ...rest
    } = $props();

    const sizes = {
        sm: { track: 'h-4 w-8', thumb: 'size-3', on: 'translate-x-4.5' },
        md: { track: 'h-6 w-11', thumb: 'size-5', on: 'translate-x-5.5' },
        lg: { track: 'h-7 w-14', thumb: 'size-6', on: 'translate-x-7.5' },
    };

    let style = $derived(sizes[size] ?? sizes.md);

    function toggle() {
        checked = !checked;
        onchange(checked);
    }
</script>

<button
    type="button"
    role="switch"
    aria-checked={checked}
    {disabled}
    onclick={toggle}
    class="inline-flex items-center gap-3 rounded-full disabled:cursor-not-allowed disabled:opacity-50
        {labelPosition === 'left' ? 'flex-row-reverse' : ''}"
    {...rest}
>
    <span
        class="flex shrink-0 items-center rounded-full transition-colors {style.track} {checked
            ? 'bg-primary-600'
            : 'bg-gray-300'}"
    >
        <span
            class="rounded-full bg-white shadow transition-transform {style.thumb} {checked
                ? style.on
                : 'translate-x-0.5'}"
        ></span>
    </span>
    {#if label}
        <span class="text-sm font-medium text-gray-700">{label}</span>
    {/if}
</button>
