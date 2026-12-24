<script>
    const uid = $props.id();

    let {
        id = uid,
        name,
        value,
        groupValue = $bindable(),
        title = '',
        description = '',
        icon = null,
        variant = 'default',
        disabled = false,
    } = $props();

    const variants = {
        default: { card: 'border-primary-600 bg-primary-50', dot: 'border-primary-600 bg-primary-600' },
        success: { card: 'border-green-500 bg-green-50', dot: 'border-green-500 bg-green-500' },
        danger: { card: 'border-red-500 bg-red-50', dot: 'border-red-500 bg-red-500' },
    };

    let checked = $derived(groupValue === value);
    let colors = $derived(variants[variant] ?? variants.default);
</script>

<label
    for={id}
    class="relative flex items-start gap-3 rounded-lg border p-3 transition-colors
        has-focus-visible:outline-2 has-focus-visible:outline-offset-1 has-focus-visible:outline-primary-500
        {checked ? colors.card : 'border-gray-200 bg-white'}
        {disabled ? 'cursor-not-allowed opacity-50' : 'cursor-pointer'}
        {!checked && !disabled ? 'hover:border-gray-300 hover:bg-gray-50' : ''}"
>
    <input {id} type="radio" {name} {value} bind:group={groupValue} {disabled} class="sr-only" />

    <span
        class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full border-2 {checked
            ? colors.dot
            : 'border-gray-300'}"
        aria-hidden="true"
    >
        {#if checked}
            <span class="size-2 rounded-full bg-white"></span>
        {/if}
    </span>

    {#if icon}
        <i class="{icon} mt-1 text-gray-500" aria-hidden="true"></i>
    {/if}

    <span class="min-w-0 flex-1">
        <span class="block text-sm font-medium text-gray-900">{title}</span>
        {#if description}
            <span class="mt-0.5 block text-xs text-gray-500">{description}</span>
        {/if}
    </span>
</label>
