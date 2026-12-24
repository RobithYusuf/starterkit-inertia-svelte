<script>
    import { isOutside, monthOf, parseDate, toDateString } from '@/Utils/calendar.js';
    import { floating } from '@/Utils/floating.js';
    import { formatDate } from '@/Utils/formatters.js';
    import Calendar from './Calendar.svelte';
    import Field from './Field.svelte';
    import Trigger from './Trigger.svelte';

    const uid = $props.id();

    // Dates are 'YYYY-MM-DD' strings. Both change at once, after the end date is chosen.
    let {
        id = uid,
        name = id,
        startDate = $bindable(''),
        endDate = $bindable(''),
        label = '',
        placeholder = 'Select date range',
        error = '',
        hint = '',
        required = false,
        disabled = false,
        minDate = null,
        maxDate = null,
        size = 'md',
        showPresets = true,
        onchange = () => {},
        ...rest
    } = $props();

    let isOpen = $state(false);
    let trigger = $state();
    let month = $derived(monthOf(startDate));

    // The first date that was clicked, and the date under the pointer after that.
    let first = $state('');
    let hovered = $state('');

    let shown = $derived(first ? [first, hovered || first].sort() : [startDate, endDate]);

    const display = (date) => formatDate(parseDate(date));

    let days = $derived(
        startDate && endDate ? Math.round((parseDate(endDate) - parseDate(startDate)) / 86_400_000) + 1 : 0,
    );
    let text = $derived(days ? `${display(startDate)} → ${display(endDate)}` : '');

    const presets = [
        { label: 'Today', range: () => [daysAgo(0), daysAgo(0)] },
        { label: 'Last 7 days', range: () => [daysAgo(6), daysAgo(0)] },
        { label: 'Last 30 days', range: () => [daysAgo(29), daysAgo(0)] },
        { label: 'This month', range: () => [dayOfMonth(0, 1), dayOfMonth(1, 0)] },
        { label: 'Last month', range: () => [dayOfMonth(-1, 1), dayOfMonth(0, 0)] },
    ];

    function daysAgo(count) {
        const now = new Date();

        return toDateString(new Date(now.getFullYear(), now.getMonth(), now.getDate() - count));
    }

    // Day 0 is the last day of the month before.
    function dayOfMonth(offset, day) {
        const now = new Date();

        return toDateString(new Date(now.getFullYear(), now.getMonth() + offset, day));
    }

    const isAllowed = (range) => range.every((date) => !isOutside(date, minDate, maxDate));

    function select(date) {
        if (first) {
            apply([first, date].sort());
        } else {
            first = date;
        }
    }

    function apply([start, end]) {
        startDate = start;
        endDate = end;
        onchange({ startDate: start, endDate: end });
        close();
    }

    function close() {
        trigger.focus();
        reset();
    }

    function reset() {
        isOpen = false;
        first = '';
        hovered = '';
    }

    function handleKeydown(event) {
        if (event.key !== 'Escape') return;

        event.preventDefault();
        event.stopPropagation();
        close();
    }
</script>

<Field {id} {label} {required} {error} {hint}>
    <input type="hidden" name="{name}_start" value={startDate} />
    <input type="hidden" name="{name}_end" value={endDate} />

    <Trigger
        {id}
        bind:element={trigger}
        bind:open={() => isOpen, (open) => (open ? (isOpen = true) : reset())}
        {text}
        icon="fas fa-calendar-alt"
        {size}
        {disabled}
        {error}
        {hint}
        onclear={text ? () => apply(['', '']) : null}
        aria-haspopup="dialog"
        {...rest}
    >
        {text || placeholder}
        {#if days}
            <span class="ml-1 rounded bg-primary-100 px-1.5 py-0.5 text-xs text-primary-700">
                {days}
                {days === 1 ? 'day' : 'days'}
            </span>
        {/if}
    </Trigger>
</Field>

{#if isOpen}
    <div
        {@attach floating(trigger, reset)}
        role="dialog"
        tabindex="-1"
        aria-label={label || placeholder}
        onkeydown={handleKeydown}
        class="fixed z-[9999] w-80 max-w-[calc(100vw-1rem)] rounded-lg border border-gray-200 bg-white p-4 shadow-lg outline-none"
    >
        {#if showPresets}
            <div class="mb-3 flex flex-wrap gap-1.5 border-b border-gray-100 pb-3">
                {#each presets as preset (preset.label)}
                    <button
                        type="button"
                        onclick={() => apply(preset.range())}
                        disabled={!isAllowed(preset.range())}
                        class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600 transition-colors hover:bg-primary-100 hover:text-primary-700 disabled:pointer-events-none disabled:opacity-50"
                    >
                        {preset.label}
                    </button>
                {/each}
            </div>
        {/if}

        <p class="mb-3 text-center text-sm text-gray-500" aria-live="polite">
            Select the <span class="font-medium text-gray-700">{first ? 'end' : 'start'} date</span>
        </p>

        <Calendar
            bind:month
            start={shown[0]}
            end={shown[1]}
            {minDate}
            {maxDate}
            onselect={select}
            onhover={(date) => (hovered = date)}
        />

        <div class="mt-3 flex justify-end border-t border-gray-100 pt-3 text-sm">
            <button type="button" onclick={close} class="text-gray-500 hover:text-gray-700">Close</button>
        </div>
    </div>
{/if}
