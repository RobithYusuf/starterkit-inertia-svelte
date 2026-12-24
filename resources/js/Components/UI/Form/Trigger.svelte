<script>
    // The button that opens the panel of a select or date picker.
    import { controlClass, sizes } from './styles.js';

    let {
        id,
        element = $bindable(),
        open = $bindable(false),
        text = '',
        placeholder = '',
        icon = '',
        size = 'md',
        disabled = false,
        error = '',
        hint = '',
        onclear = null,
        children,
        ...rest
    } = $props();

    function handleKeydown(event) {
        if (event.key === 'ArrowDown' && !open) {
            event.preventDefault();
            open = true;
        }
    }
</script>

<div class="relative">
    <button
        bind:this={element}
        type="button"
        {id}
        {disabled}
        onclick={() => (open = !open)}
        onkeydown={handleKeydown}
        class="{controlClass({ error, disabled })} flex items-center gap-2 px-3 text-left {sizes[size]}"
        aria-expanded={open}
        aria-describedby={error || hint ? `${id}-message` : undefined}
        {...rest}
    >
        {#if icon}
            <i class="{icon} text-gray-400" aria-hidden="true"></i>
        {/if}
        <span class="min-w-0 flex-1 truncate {onclear ? 'pr-6' : ''} {text ? 'text-gray-900' : 'text-gray-500'}">
            {#if children}{@render children()}{:else}{text || placeholder}{/if}
        </span>
        <i
            class="fas fa-chevron-down text-xs text-gray-400 transition-transform {open ? 'rotate-180' : ''}"
            aria-hidden="true"
        ></i>
    </button>

    {#if onclear && !disabled}
        <button
            type="button"
            onclick={onclear}
            class="absolute inset-y-0 right-8 flex items-center px-2 text-xs text-gray-400 hover:text-gray-600"
            aria-label="Clear"
        >
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    {/if}
</div>
