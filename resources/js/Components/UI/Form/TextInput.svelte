<script>
    import Field from './Field.svelte';
    import { controlClass, sizes } from './styles.js';

    const uid = $props.id();

    let {
        id = uid,
        name = id,
        type = 'text',
        value = $bindable(''),
        label = '',
        icon = '',
        iconPosition = 'left',
        error = '',
        hint = '',
        required = false,
        disabled = false,
        readonly = false,
        size = 'md',
        trailing,
        ...rest
    } = $props();

    let paddingLeft = $derived(icon && iconPosition === 'left' ? 'pl-10' : 'pl-3');
    let paddingRight = $derived(trailing || (icon && iconPosition === 'right') ? 'pr-10' : 'pr-3');
</script>

<Field {id} {label} {required} {error} {hint}>
    <div class="relative">
        {#if icon}
            <div
                class="pointer-events-none absolute inset-y-0 flex items-center text-gray-400 {iconPosition === 'left'
                    ? 'left-0 pl-3'
                    : 'right-0 pr-3'}"
            >
                <i class={icon} aria-hidden="true"></i>
            </div>
        {/if}

        <input
            {id}
            {name}
            {type}
            bind:value
            {required}
            {disabled}
            {readonly}
            class="{controlClass({ error, disabled, readonly })} {paddingLeft} {paddingRight} {sizes[size]}"
            aria-invalid={error ? 'true' : undefined}
            aria-describedby={error || hint ? `${id}-message` : undefined}
            {...rest}
        />

        {@render trailing?.()}
    </div>
</Field>
