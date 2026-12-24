<script>
    import Field from './Field.svelte';
    import { controlClass } from './styles.js';

    const uid = $props.id();

    // The value is a comma separated string, for example 'php,laravel'.
    let {
        id = uid,
        name = id,
        value = $bindable(''),
        label = '',
        placeholder = '',
        error = '',
        required = false,
        disabled = false,
        maxTags = null,
        allowDuplicates = false,
        validateTag = () => true,
        suggestions = [],
        size = 'md',
        onchange = () => {},
    } = $props();

    let query = $state('');
    let input = $state();
    let focused = $state(false);

    let tags = $derived(value ? value.split(',').filter((tag) => tag.trim()) : []);
    let isFull = $derived(maxTags !== null && tags.length >= maxTags);

    let matches = $derived(
        focused && query
            ? suggestions
                  .filter((tag) => tag.toLowerCase().includes(query.toLowerCase()))
                  .filter((tag) => allowDuplicates || !tags.includes(tag))
                  .slice(0, 5)
            : [],
    );

    const sizes = {
        sm: 'min-h-[34px] text-sm',
        md: 'min-h-[42px] text-sm',
        lg: 'min-h-[46px] text-base',
    };

    function update(newTags) {
        value = newTags.join(',');
        onchange(newTags);
    }

    function add(text) {
        const tag = text.trim();

        if (!tag || isFull || (!allowDuplicates && tags.includes(tag)) || !validateTag(tag)) return;

        update([...tags, tag]);
        query = '';
    }

    const removeAt = (position) => update(tags.filter((_, index) => index !== position));

    function handleKeydown(event) {
        if (event.key === ',' || (event.key === 'Enter' && query)) {
            event.preventDefault();
            add(query);
        } else if (event.key === 'Backspace' && !query && tags.length > 0) {
            removeAt(tags.length - 1);
        }
    }
</script>

<Field {id} {label} {required} {error} hint={maxTags ? `${tags.length} / ${maxTags} tags` : ''}>
    <input type="hidden" {name} {value} />

    <div class="relative">
        <!-- A click next to the tags focuses the input, which is reachable by keyboard itself. -->
        <!-- svelte-ignore a11y_click_events_have_key_events -->
        <!-- svelte-ignore a11y_no_static_element_interactions -->
        <div
            onclick={(event) => event.target === event.currentTarget && input?.focus()}
            class="{controlClass({ error, disabled })} flex cursor-text flex-wrap items-center gap-1.5 px-3 py-2
                focus-within:border-primary-500 focus-within:ring-2 focus-within:ring-primary-500/20 {sizes[size]}"
        >
            {#each tags as tag, index (`${index}-${tag}`)}
                <span
                    class="inline-flex items-center gap-1 rounded-full bg-primary-100 px-2 py-0.5 text-sm text-primary-700"
                >
                    {tag}
                    {#if !disabled}
                        <button
                            type="button"
                            onclick={() => removeAt(index)}
                            class="text-xs hover:text-primary-900"
                            aria-label="Remove {tag}"
                        >
                            <i class="fas fa-times" aria-hidden="true"></i>
                        </button>
                    {/if}
                </span>
            {/each}

            <input
                bind:this={input}
                type="text"
                {id}
                bind:value={query}
                onkeydown={handleKeydown}
                onfocus={() => (focused = true)}
                onblur={() => (focused = false)}
                {placeholder}
                disabled={disabled || isFull}
                class="min-w-[120px] flex-1 bg-transparent text-sm outline-none {isFull ? 'hidden' : ''}"
                aria-invalid={error ? 'true' : undefined}
                aria-describedby={error || maxTags ? `${id}-message` : undefined}
            />
        </div>

        {#if matches.length > 0}
            <div
                class="absolute z-50 mt-1 w-full overflow-hidden rounded-lg border border-gray-200 bg-white py-1 shadow-lg"
            >
                {#each matches as tag (tag)}
                    <!-- Keeping the focus in the input keeps the list open until the click is handled. -->
                    <button
                        type="button"
                        tabindex="-1"
                        onmousedown={(event) => event.preventDefault()}
                        onclick={() => add(tag)}
                        class="block w-full px-3 py-2 text-left text-sm hover:bg-gray-100"
                    >
                        {tag}
                    </button>
                {/each}
            </div>
        {/if}
    </div>
</Field>
