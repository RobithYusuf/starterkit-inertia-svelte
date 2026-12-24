<script>
    // items: strings or { label, icon?, badge?, disabled? }. Render the active panel yourself.
    let {
        items = [],
        activeTab = $bindable(0),
        variant = 'underline',
        size = 'md',
        fullWidth = false,
        label = 'Tabs',
        onchange = () => {},
    } = $props();

    let tabs = $state([]);

    const variants = {
        underline: {
            container: 'border-b border-gray-200',
            tab: '-mb-px border-b-2',
            active: 'border-primary-600 text-primary-600',
            inactive: 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
        },
        pills: {
            container: 'gap-2',
            tab: 'rounded-lg',
            active: 'bg-primary-600 text-white',
            inactive: 'text-gray-500 hover:bg-gray-100 hover:text-gray-700',
        },
        boxed: {
            container: 'gap-1 rounded-lg bg-gray-100 p-1',
            tab: 'rounded-md',
            active: 'bg-white text-gray-900 shadow-sm',
            inactive: 'text-gray-500 hover:text-gray-700',
        },
    };

    const sizes = {
        sm: 'px-3 py-1.5 text-sm',
        md: 'px-4 py-2 text-sm',
        lg: 'px-6 py-3 text-base',
    };

    let style = $derived(variants[variant] ?? variants.underline);

    function select(index) {
        activeTab = index;
        onchange(index, items[index]);
    }

    function handleKeydown(event) {
        const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];

        if (!step) return;

        let index = activeTab;

        do index = (index + step + items.length) % items.length;
        while (items[index].disabled && index !== activeTab);

        event.preventDefault();
        select(index);
        tabs[index].focus();
    }
</script>

<div class="flex {style.container} {fullWidth ? 'w-full' : ''}" role="tablist" aria-label={label}>
    {#each items as item, index (index)}
        <button
            bind:this={tabs[index]}
            type="button"
            role="tab"
            aria-selected={activeTab === index}
            tabindex={activeTab === index ? 0 : -1}
            onclick={() => select(index)}
            onkeydown={handleKeydown}
            disabled={item.disabled}
            class="font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50 {sizes[
                size
            ]} {style.tab}
                {activeTab === index ? style.active : style.inactive}
                {fullWidth ? 'flex-1 text-center' : ''}"
        >
            {#if item.icon}<i class="{item.icon} mr-2" aria-hidden="true"></i>{/if}
            {item.label ?? item}
            {#if item.badge}
                <span class="ml-2 rounded-full bg-primary-100 px-2 py-0.5 text-xs text-primary-700">{item.badge}</span>
            {/if}
        </button>
    {/each}
</div>
