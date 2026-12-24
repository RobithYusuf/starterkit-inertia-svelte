<script>
    import Field from './Field.svelte';
    import { controlClass } from './styles.js';

    const uid = $props.id();

    let {
        id = uid,
        name = id,
        value = $bindable(''),
        label = '',
        rows = 4,
        maxlength = null,
        error = '',
        hint = '',
        required = false,
        disabled = false,
        readonly = false,
        resize = 'vertical',
        showCount = false,
        ...rest
    } = $props();

    const resizeStyles = {
        none: 'resize-none',
        vertical: 'resize-y',
        horizontal: 'resize-x',
        both: 'resize',
    };
</script>

<Field {id} {label} {required} {error} {hint}>
    <textarea
        {id}
        {name}
        bind:value
        {rows}
        {maxlength}
        {required}
        {disabled}
        {readonly}
        class="{controlClass({ error, disabled, readonly })} block px-3 py-2 text-sm {resizeStyles[resize]}"
        aria-invalid={error ? 'true' : undefined}
        aria-describedby={error || hint ? `${id}-message` : undefined}
        {...rest}></textarea>

    {#if showCount}
        <p class="mt-1 text-right text-xs text-gray-500">
            {value?.length ?? 0}{maxlength ? ` / ${maxlength}` : ''}
        </p>
    {/if}
</Field>
