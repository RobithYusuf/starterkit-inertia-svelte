<script>
    import Field from './Field.svelte';
    import Listbox from './Listbox.svelte';
    import Trigger from './Trigger.svelte';
    import { toItems } from './styles.js';

    const uid = $props.id();

    let {
        id = uid,
        name = id,
        value = $bindable([]),
        label = '',
        options = [],
        placeholder = 'Select options',
        error = '',
        hint = '',
        required = false,
        disabled = false,
        searchable = false,
        maxDisplay = 3,
        size = 'md',
        onchange = () => {},
        ...rest
    } = $props();

    let isOpen = $state(false);
    let trigger = $state();

    let items = $derived(toItems(options));
    let selected = $derived(items.filter((item) => value.includes(item.value)));

    let text = $derived.by(() => {
        const labels = selected.slice(0, maxDisplay).map((item) => item.label);
        const hidden = selected.length - labels.length;

        return labels.join(', ') + (hidden > 0 ? ` +${hidden} more` : '');
    });

    function update(newValue) {
        value = newValue;
        onchange(newValue);
    }

    function toggle(item) {
        update(value.includes(item.value) ? value.filter((entry) => entry !== item.value) : [...value, item.value]);
    }
</script>

<Field {id} {label} {required} {error} {hint}>
    <input type="hidden" {name} value={value.join(',')} />

    <Trigger
        {id}
        bind:element={trigger}
        bind:open={isOpen}
        {text}
        {placeholder}
        {size}
        {disabled}
        {error}
        {hint}
        aria-haspopup="listbox"
        {...rest}
    />
</Field>

{#if isOpen}
    <Listbox
        {id}
        {trigger}
        {label}
        {items}
        {searchable}
        multiple
        isSelected={(item) => value.includes(item.value)}
        onselect={toggle}
        onclose={() => (isOpen = false)}
    >
        {#snippet footer()}
            {#if selected.length > 0}
                <div class="flex items-center justify-between border-t border-gray-100 bg-gray-50 px-3 py-2 text-xs">
                    <span class="text-gray-500">{selected.length} selected</span>
                    <button type="button" onclick={() => update([])} class="text-red-600 hover:text-red-700">
                        Clear all
                    </button>
                </div>
            {/if}
        {/snippet}
    </Listbox>
{/if}
