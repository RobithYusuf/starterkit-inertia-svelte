<script>
    let { open = $bindable(false), align = 'left', width = 'w-48', trigger, children } = $props();

    let container = $state();

    const alignments = {
        left: 'left-0',
        right: 'right-0',
        center: 'left-1/2 -translate-x-1/2',
    };

    function handlePointerDown(event) {
        if (open && !container.contains(event.target)) open = false;
    }

    function handleKeydown(event) {
        if (open && event.key === 'Escape') {
            open = false;
            container.querySelector('button, a')?.focus();
        }
    }
</script>

<svelte:document onpointerdown={handlePointerDown} onkeydown={handleKeydown} />

<!-- The trigger snippet must contain a button, whose click bubbles up to this element. -->
<div class="relative inline-block" bind:this={container}>
    <!-- svelte-ignore a11y_click_events_have_key_events -->
    <!-- svelte-ignore a11y_no_static_element_interactions -->
    <div onclick={() => (open = !open)}>
        {@render trigger?.({ open })}
    </div>

    {#if open}
        <!-- svelte-ignore a11y_click_events_have_key_events -->
        <!-- svelte-ignore a11y_no_static_element_interactions -->
        <div
            class="absolute z-50 mt-2 overflow-hidden rounded-lg bg-white py-1 shadow-lg ring-1 ring-black/5 {width} {alignments[
                align
            ]}"
            onclick={() => (open = false)}
        >
            {@render children?.()}
        </div>
    {/if}
</div>
