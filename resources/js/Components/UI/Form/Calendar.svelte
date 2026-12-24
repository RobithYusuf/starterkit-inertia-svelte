<script>
    // One month of days, used by DatePicker and DateRangePicker.
    import { tick, untrack } from 'svelte';
    import {
        calendarDays,
        dayNames,
        isOutside,
        monthNames,
        monthOf,
        shiftDays,
        shiftMonth,
        toDateString,
    } from '@/Utils/calendar.js';
    import { formatDate } from '@/Utils/formatters.js';

    let {
        month = $bindable(),
        start = '',
        end = start,
        minDate = null,
        maxDate = null,
        onselect,
        onhover = () => {},
    } = $props();

    const today = toDateString(new Date());

    const steps = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 };

    let grid = $state();
    let cursor = $state(untrack(() => start) || today);

    let days = $derived(calendarDays(month));

    // Only one day is in the tab order, the arrow keys move between the days.
    let focusable = $derived(
        days.some((day) => day.date === cursor) ? cursor : days.find((day) => day.isCurrentMonth).date,
    );

    async function handleKeydown(event) {
        const step = steps[event.key];

        if (!step) return;

        event.preventDefault();

        const next = shiftDays(focusable, step);

        if (isOutside(next, minDate, maxDate)) return;

        cursor = next;
        month = monthOf(next);
        await tick();
        grid.querySelector(`[data-date="${next}"]`)?.focus();
    }

    function dayClass({ date, isCurrentMonth }) {
        if (date === start || date === end) return 'bg-primary-600 font-semibold text-white rounded-md';
        if (start && end && date > start && date < end) return 'bg-primary-50 text-primary-800';

        return `rounded-md hover:bg-gray-100 ${isCurrentMonth ? 'text-gray-700' : 'text-gray-400'} ${
            date === today ? 'ring-2 ring-primary-500 ring-inset' : ''
        }`;
    }
</script>

{#snippet monthButton(offset, label, icon)}
    <button
        type="button"
        onclick={() => (month = shiftMonth(month, offset))}
        class="rounded-lg px-2.5 py-1.5 text-gray-600 transition-colors hover:bg-gray-100"
        aria-label={label}
    >
        <i class={icon} aria-hidden="true"></i>
    </button>
{/snippet}

<div class="mb-3 flex items-center justify-between">
    {@render monthButton(-1, 'Previous month', 'fas fa-chevron-left')}
    <span class="font-medium text-gray-900" aria-live="polite">{monthNames[month.month]} {month.year}</span>
    {@render monthButton(1, 'Next month', 'fas fa-chevron-right')}
</div>

<div class="mb-1 grid grid-cols-7 text-center text-xs font-medium text-gray-500" aria-hidden="true">
    {#each dayNames as name (name)}
        <span class="py-1">{name}</span>
    {/each}
</div>

<div bind:this={grid} class="grid grid-cols-7 gap-y-0.5" role="group" aria-label="Days">
    {#each days as day (day.date)}
        <button
            type="button"
            onclick={() => onselect(day.date)}
            onmouseenter={() => onhover(day.date)}
            onfocus={() => {
                cursor = day.date;
                onhover(day.date);
            }}
            onkeydown={handleKeydown}
            tabindex={day.date === focusable ? 0 : -1}
            data-date={day.date}
            data-autofocus={day.date === focusable ? '' : undefined}
            disabled={isOutside(day.date, minDate, maxDate)}
            class="h-9 text-sm transition-colors disabled:pointer-events-none disabled:line-through disabled:opacity-30 {dayClass(
                day,
            )}"
            aria-label={formatDate(`${day.date}T00:00`, { dateStyle: 'full' })}
            aria-pressed={day.date === start || day.date === end}
            aria-current={day.date === today ? 'date' : undefined}
        >
            {day.day}
        </button>
    {/each}
</div>
