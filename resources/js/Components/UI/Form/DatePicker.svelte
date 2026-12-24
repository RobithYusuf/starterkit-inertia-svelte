<script>
    import { formatPattern, isOutside, monthOf, toDateString } from '@/Utils/calendar.js';
    import { floating } from '@/Utils/floating.js';
    import Calendar from './Calendar.svelte';
    import Field from './Field.svelte';
    import Trigger from './Trigger.svelte';

    const uid = $props.id();

    // Dates are 'YYYY-MM-DD' strings. "format" only changes how the value is shown.
    let {
        id = uid,
        name = id,
        value = $bindable(''),
        label = '',
        placeholder = 'Select date',
        error = '',
        hint = '',
        required = false,
        disabled = false,
        minDate = null,
        maxDate = null,
        format = 'YYYY-MM-DD',
        size = 'md',
        onchange = () => {},
        ...rest
    } = $props();

    const today = toDateString(new Date());

    let isOpen = $state(false);
    let trigger = $state();
    let month = $derived(monthOf(value));

    function select(date) {
        value = date;
        onchange(date);
        close();
    }

    function close() {
        trigger.focus();
        isOpen = false;
    }

    function handleKeydown(event) {
        if (event.key !== 'Escape') return;

        event.preventDefault();
        event.stopPropagation();
        close();
    }
</script>

<Field {id} {label} {required} {error} {hint}>
    <input type="hidden" {name} {value} />

    <Trigger
        {id}
        bind:element={trigger}
        bind:open={isOpen}
        text={value ? formatPattern(value, format) : ''}
        {placeholder}
        icon="fas fa-calendar"
        {size}
        {disabled}
        {error}
        {hint}
        onclear={value ? () => select('') : null}
        aria-haspopup="dialog"
        {...rest}
    />
</Field>

{#if isOpen}
    <div
        {@attach floating(trigger, () => (isOpen = false))}
        role="dialog"
        tabindex="-1"
        aria-label={label || placeholder}
        onkeydown={handleKeydown}
        class="fixed z-[9999] w-72 rounded-lg border border-gray-200 bg-white p-3 shadow-lg outline-none"
    >
        <Calendar bind:month start={value} {minDate} {maxDate} onselect={select} />

        <div class="mt-3 flex justify-between border-t border-gray-100 pt-3 text-sm">
            <button
                type="button"
                onclick={() => select(today)}
                disabled={isOutside(today, minDate, maxDate)}
                class="text-primary-600 hover:text-primary-700 disabled:opacity-50"
            >
                Today
            </button>
            <button type="button" onclick={close} class="text-gray-500 hover:text-gray-700">Close</button>
        </div>
    </div>
{/if}
