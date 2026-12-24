<script>
    const uid = $props.id();

    let {
        id = uid,
        name = id,
        value = $bindable(0),
        label = '',
        min = 0,
        max = 100,
        step = 1,
        showValue = true,
        showMinMax = false,
        disabled = false,
        onchange = () => {},
        ...rest
    } = $props();
</script>

<div>
    {#if label || showValue}
        <div class="mb-2 flex items-center justify-between">
            <label for={id} class="text-sm font-medium text-gray-700">{label}</label>
            {#if showValue}
                <output for={id} class="text-sm font-semibold text-primary-600">{value}</output>
            {/if}
        </div>
    {/if}

    <input
        type="range"
        {id}
        {name}
        {min}
        {max}
        {step}
        {disabled}
        bind:value
        oninput={() => onchange(value)}
        class="block w-full cursor-pointer accent-primary-600 disabled:cursor-not-allowed disabled:opacity-50"
        {...rest}
    />

    {#if showMinMax}
        <div class="mt-1.5 flex justify-between text-xs text-gray-500">
            <span>{min}</span>
            <span>{max}</span>
        </div>
    {/if}
</div>
