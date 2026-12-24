<script>
    const uid = $props.id();

    let {
        id = uid,
        name = id,
        checked = $bindable(false),
        value = 'on',
        label = '',
        description = '',
        disabled = false,
        error = '',
        indeterminate = false,
        size = 'md',
        onchange = () => {},
        ...rest
    } = $props();

    const sizes = { sm: 'size-4', md: 'size-5', lg: 'size-6' };
</script>

<div class="flex gap-3 {description || error ? 'items-start' : 'items-center'}">
    <input
        type="checkbox"
        {id}
        {name}
        {value}
        bind:checked
        {indeterminate}
        {disabled}
        onchange={() => onchange(checked)}
        class="{sizes[size]} shrink-0 rounded disabled:cursor-not-allowed disabled:opacity-50"
        aria-invalid={error ? 'true' : undefined}
        {...rest}
    />

    {#if label || description || error}
        <div class="min-w-0 flex-1">
            {#if label}
                <label
                    for={id}
                    class="block text-sm font-medium text-gray-700 {disabled
                        ? 'cursor-not-allowed opacity-50'
                        : 'cursor-pointer'}"
                >
                    {label}
                </label>
            {/if}
            {#if description}
                <p class="mt-0.5 text-xs text-gray-500">{description}</p>
            {/if}
            {#if error}
                <p class="mt-1 text-sm text-red-600">{error}</p>
            {/if}
        </div>
    {/if}
</div>
