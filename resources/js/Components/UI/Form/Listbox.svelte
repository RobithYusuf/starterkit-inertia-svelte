<script>
    // The option list of Select and MultiSelect.
    import { untrack } from 'svelte';
    import { floating } from '@/Utils/floating.js';
    import { controlClass } from './styles.js';

    let {
        id,
        trigger,
        label = 'Options',
        items,
        isSelected,
        multiple = false,
        searchable = false,
        onselect,
        onclose,
        footer,
    } = $props();

    let query = $state('');
    let visibleItems = $derived(items.filter((item) => item.label.toLowerCase().includes(query.toLowerCase())));
    let highlighted = $state(untrack(() => items.findIndex(isSelected)));
    let activeOption = $derived(visibleItems[highlighted] ? `${id}-option-${highlighted}` : undefined);

    function close() {
        trigger.focus();
        onclose();
    }

    function select(item) {
        if (!item || item.disabled) return;

        onselect(item);

        if (!multiple) close();
    }

    function handleKeydown(event) {
        const actions = {
            ArrowDown: () => (highlighted = Math.min(highlighted + 1, visibleItems.length - 1)),
            ArrowUp: () => (highlighted = Math.max(highlighted - 1, 0)),
            Enter: () => select(visibleItems[highlighted]),
            Escape: close,
        };

        if (!searchable) actions[' '] = actions.Enter;

        // The focus returns to the trigger, from where the browser moves it to the next field.
        if (event.key === 'Tab') return close();
        if (!actions[event.key]) return;

        event.preventDefault();
        event.stopPropagation();
        actions[event.key]();
    }

    function scrollTo(isHighlighted) {
        return (node) => {
            if (isHighlighted) node.scrollIntoView({ block: 'nearest' });
        };
    }
</script>

<div
    {@attach floating(trigger, onclose, { matchWidth: true })}
    class="fixed z-[9999] overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg"
>
    {#if searchable}
        <div class="border-b border-gray-100 p-2">
            <input
                data-autofocus
                type="text"
                bind:value={query}
                oninput={() => (highlighted = 0)}
                onkeydown={handleKeydown}
                placeholder="Search..."
                role="combobox"
                aria-label="Search options"
                aria-expanded="true"
                aria-controls="{id}-listbox"
                aria-activedescendant={activeOption}
                class="{controlClass()} px-3 py-1.5 text-sm"
            />
        </div>
    {/if}

    <div
        id="{id}-listbox"
        role="listbox"
        tabindex="-1"
        aria-label={label || 'Options'}
        aria-multiselectable={multiple || undefined}
        aria-activedescendant={activeOption}
        onkeydown={searchable ? undefined : handleKeydown}
        class="max-h-60 overflow-y-auto py-1 outline-none"
    >
        {#each visibleItems as item, index (item.value)}
            {const selected = $derived(isSelected(item))}
            <!-- The listbox or the search field handles the keyboard. -->
            <!-- svelte-ignore a11y_click_events_have_key_events -->
            <div
                id="{id}-option-{index}"
                role="option"
                tabindex="-1"
                aria-selected={selected}
                aria-disabled={item.disabled || undefined}
                {@attach scrollTo(index === highlighted)}
                onclick={() => select(item)}
                onmousemove={() => (highlighted = index)}
                class="flex items-center gap-3 px-3 py-2 text-sm
                    {index === highlighted ? 'bg-gray-100' : ''}
                    {selected ? 'font-medium text-primary-700' : 'text-gray-700'}
                    {item.disabled ? 'cursor-not-allowed opacity-50' : 'cursor-pointer'}"
            >
                {#if multiple}
                    <span
                        class="flex size-4 shrink-0 items-center justify-center rounded border {selected
                            ? 'border-primary-600 bg-primary-600 text-white'
                            : 'border-gray-300'}"
                        aria-hidden="true"
                    >
                        {#if selected}<i class="fas fa-check text-[10px]"></i>{/if}
                    </span>
                {/if}
                <span class="min-w-0 flex-1 truncate">{item.label}</span>
                {#if selected && !multiple}
                    <i class="fas fa-check text-xs text-primary-600" aria-hidden="true"></i>
                {/if}
            </div>
        {:else}
            <p class="px-3 py-6 text-center text-sm text-gray-500">No options found</p>
        {/each}
    </div>

    {@render footer?.()}
</div>
