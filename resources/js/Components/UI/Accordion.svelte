<script>
    import { untrack } from 'svelte';

    const uid = $props.id();

    // items: { title, icon?, content } where content is a string or a snippet.
    let { items = [], multiple = false, defaultOpen = [] } = $props();

    let open = $state(untrack(() => [...defaultOpen]));

    function toggle(index) {
        if (open.includes(index)) open = open.filter((other) => other !== index);
        else open = multiple ? [...open, index] : [index];
    }
</script>

<div class="divide-y divide-gray-200 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
    {#each items as item, index (index)}
        {const isOpen = $derived(open.includes(index))}
        <div>
            <button
                type="button"
                id="{uid}-header-{index}"
                onclick={() => toggle(index)}
                class="flex w-full items-center gap-3 px-4 py-3.5 text-left transition-colors hover:bg-gray-50"
                aria-expanded={isOpen}
                aria-controls="{uid}-panel-{index}"
            >
                {#if item.icon}
                    <i class="{item.icon} text-primary-500" aria-hidden="true"></i>
                {/if}
                <span class="flex-1 font-medium text-gray-900">{item.title}</span>
                <i
                    class="fas fa-chevron-down text-primary-500 transition-transform {isOpen ? 'rotate-180' : ''}"
                    aria-hidden="true"
                ></i>
            </button>

            <div
                id="{uid}-panel-{index}"
                role="region"
                aria-labelledby="{uid}-header-{index}"
                hidden={!isOpen}
                class="px-4 pb-4 text-sm text-gray-600 {item.icon ? 'pl-11' : ''}"
            >
                {#if typeof item.content === 'function'}
                    {@render item.content()}
                {:else}
                    {item.content}
                {/if}
            </div>
        </div>
    {/each}
</div>
