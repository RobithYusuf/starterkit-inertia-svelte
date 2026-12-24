<script>
    import { formatNumber } from '@/Utils/formatters.js';

    // items: [{ label, value }], compared by the length of their bars.
    let { items } = $props();

    let max = $derived(Math.max(...items.map((item) => item.value), 1));
</script>

<ul class="space-y-3 text-sm">
    {#each items as item (item.label)}
        <li>
            <p class="mb-1 truncate text-gray-700">{item.label}</p>
            <div class="flex items-center gap-2">
                <div class="flex-1">
                    <div class="h-3 rounded-r bg-primary-500" style="width: {(item.value / max) * 100}%"></div>
                </div>
                <span class="w-10 text-right font-medium text-gray-900 tabular-nums">{formatNumber(item.value)}</span>
            </div>
        </li>
    {/each}
</ul>
