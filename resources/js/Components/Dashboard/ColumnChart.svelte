<script>
    import { formatNumber } from '@/Utils/formatters.js';

    // data: [{ label, value }]. For a single series of whole numbers, such as counts per day.
    let { data, title, unit = '' } = $props();

    let active = $state(null);

    // Rounds the axis up to clean steps of 1, 2 or 5.
    let step = $derived.by(() => {
        const rough = Math.max(...data.map((item) => item.value), 1) / 4;
        const magnitude = 10 ** Math.floor(Math.log10(rough));
        const nice = [1, 2, 5, 10].find((factor) => factor * magnitude >= rough) * magnitude;

        return Math.max(1, nice);
    });
    let top = $derived(Math.ceil(Math.max(...data.map((item) => item.value), 1) / step) * step);
    let ticks = $derived(Array.from({ length: top / step + 1 }, (_, index) => index * step));

    // At most 7 labels, so they never overlap.
    let labelInterval = $derived(Math.ceil(data.length / 7));

    const center = (index) => `${((index + 0.5) / data.length) * 100}%`;
</script>

<figure>
    <div class="flex h-56 gap-3 text-xs text-gray-500 tabular-nums" aria-hidden="true">
        <div class="relative w-8 shrink-0">
            {#each ticks as tick (tick)}
                <span class="absolute right-0 translate-y-1/2" style="bottom: {(tick / top) * 100}%">
                    {formatNumber(tick)}
                </span>
            {/each}
        </div>

        <div class="relative flex-1">
            {#each ticks as tick (tick)}
                <div
                    class="absolute inset-x-0 border-t {tick === 0 ? 'border-gray-300' : 'border-gray-100'}"
                    style="bottom: {(tick / top) * 100}%"
                ></div>
            {/each}

            <div class="absolute inset-0 flex" onpointerleave={() => (active = null)} role="presentation">
                {#each data as item, index (item.label)}
                    <div
                        class="flex h-full min-w-0 flex-1 items-end justify-center px-px"
                        onpointerenter={() => (active = index)}
                        role="presentation"
                    >
                        <div
                            class="w-full max-w-6 rounded-t transition-colors {active === index
                                ? 'bg-primary-700'
                                : 'bg-primary-500'}"
                            style="height: {(item.value / top) * 100}%"
                        ></div>
                    </div>
                {/each}
            </div>

            {#if active !== null && data[active]}
                <div
                    class="pointer-events-none absolute -top-2 z-10 -translate-x-1/2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-center whitespace-nowrap shadow-lg"
                    style="left: clamp(3rem, {center(active)}, calc(100% - 3rem))"
                >
                    <p class="text-sm font-semibold text-gray-900">{formatNumber(data[active].value)} {unit}</p>
                    <p>{data[active].label}</p>
                </div>
            {/if}
        </div>
    </div>

    <div class="relative mt-2 ml-11 h-4 text-xs text-gray-500" aria-hidden="true">
        {#each data as item, index (item.label)}
            {#if index % labelInterval === 0}
                <span class="absolute -translate-x-1/2 whitespace-nowrap" style="left: {center(index)}">
                    {item.label}
                </span>
            {/if}
        {/each}
    </div>

    <table class="sr-only">
        <caption>{title}</caption>
        <tbody>
            {#each data as item (item.label)}
                <tr>
                    <th scope="row">{item.label}</th>
                    <td>{item.value}</td>
                </tr>
            {/each}
        </tbody>
    </table>
</figure>
