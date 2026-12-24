<script>
    import Field from './Field.svelte';
    import Listbox from './Listbox.svelte';
    import Trigger from './Trigger.svelte';
    import { toItems } from './styles.js';

    const uid = $props.id();

    let {
        id = uid,
        name = id,
        value = $bindable(''),
        label = '',
        options = [],
        placeholder = 'Select an option',
        error = '',
        hint = '',
        required = false,
        disabled = false,
        searchable = false,
        size = 'md',
        onchange = () => {},
        ...rest
    } = $props();

    let isOpen = $state(false);
    let trigger = $state();

    let items = $derived(toItems(options));
    let selected = $derived(items.find((item) => item.value === value));

    function select(item) {
        value = item.value;
        onchange(item.value, item);
    }
</script>

<Field {id} {label} {required} {error} {hint}>
    <input type="hidden" {name} {value} />

    <Trigger
        {id}
        bind:element={trigger}
        bind:open={isOpen}
        text={selected?.label}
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
        isSelected={(item) => item.value === value}
        onselect={select}
        onclose={() => (isOpen = false)}
    />
{/if}
