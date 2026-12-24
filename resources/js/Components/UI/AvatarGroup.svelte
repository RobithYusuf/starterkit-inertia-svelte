<script>
    import Avatar from './Avatar.svelte';

    let { avatars = [], max = 4, size = 'md', spacing = 'tight' } = $props();

    let remaining = $derived(avatars.length - max);

    const spacings = {
        tight: '-space-x-2',
        normal: '-space-x-1',
        loose: 'space-x-1',
    };

    const sizes = {
        xs: 'size-6 text-xs',
        sm: 'size-8 text-xs',
        md: 'size-10 text-sm',
        lg: 'size-12 text-sm',
        xl: 'size-16 text-base',
    };
</script>

<div class="flex items-center {spacings[spacing]}">
    {#each avatars.slice(0, max) as avatar, index (index)}
        <Avatar src={avatar.src} name={avatar.name} {size} showBorder />
    {/each}

    {#if remaining > 0}
        <span
            class="z-0 flex items-center justify-center rounded-full bg-gray-200 font-medium text-gray-600 ring-2 ring-white {sizes[
                size
            ]}"
            aria-label="{remaining} more"
        >
            +{remaining}
        </span>
    {/if}
</div>
