<script>
    import { formatNumber } from '@/Utils/formatters.js';

    // "meta" accepts a Laravel paginator as is.
    let { meta = {}, onpageChange = () => {} } = $props();

    let current = $derived(Number(meta.current_page) || 1);
    let last = $derived(Number(meta.last_page) || 1);

    // First and last page, plus two pages on both sides of the current one.
    let pages = $derived.by(() => {
        const visible = Array.from({ length: last }, (_, index) => index + 1).filter(
            (page) => last <= 9 || page === 1 || page === last || Math.abs(page - current) <= 2,
        );

        return visible.flatMap((page, index) => {
            const previous = visible[index - 1] ?? page - 1;

            return page - previous > 1 ? [`gap-${page}`, page] : [page];
        });
    });

    const base = 'min-w-9 rounded-md border px-2.5 py-1.5 text-sm font-medium transition-colors';
    const idle = 'border-gray-200 bg-white text-gray-700 hover:border-gray-300 hover:bg-gray-50';
    const disabled = 'disabled:pointer-events-none disabled:bg-gray-100 disabled:text-gray-400';
</script>

{#if meta.total > 0}
    <div class="flex w-full flex-col items-center justify-between gap-4 sm:flex-row">
        <p class="text-sm text-gray-600">
            Showing <span class="font-medium">{formatNumber(meta.from)}</span> to
            <span class="font-medium">{formatNumber(meta.to)}</span> of
            <span class="font-medium">{formatNumber(meta.total)}</span> results
        </p>

        {#if last > 1}
            <nav class="flex flex-wrap items-center justify-center gap-1" aria-label="Pagination">
                <button
                    type="button"
                    onclick={() => onpageChange(current - 1)}
                    disabled={current === 1}
                    class="{base} {idle} {disabled}"
                    aria-label="Previous page"
                >
                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                </button>

                {#each pages as page (page)}
                    {#if typeof page === 'string'}
                        <span class="px-2 py-1 text-sm text-gray-400" aria-hidden="true">…</span>
                    {:else if page === current}
                        <span
                            class="{base} border-primary-600 bg-primary-600 text-center text-white"
                            aria-current="page"
                        >
                            {page}
                        </span>
                    {:else}
                        <button
                            type="button"
                            onclick={() => onpageChange(page)}
                            class="{base} {idle}"
                            aria-label="Page {page}"
                        >
                            {page}
                        </button>
                    {/if}
                {/each}

                <button
                    type="button"
                    onclick={() => onpageChange(current + 1)}
                    disabled={current === last}
                    class="{base} {idle} {disabled}"
                    aria-label="Next page"
                >
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                </button>
            </nav>
        {/if}
    </div>
{/if}
