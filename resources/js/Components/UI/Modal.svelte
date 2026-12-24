<script>
    import { fade, fly } from 'svelte/transition';

    let {
        show = false,
        title = '',
        size = 'md',
        closeOnEscape = true,
        closeOnClickOutside = true,
        showClose = true,
        showFooter = true,
        showHeader = true,
        scrollable = false,
        className = '',
        onclose = () => {},
        children,
        footer,
        header,
    } = $props();

    const titleId = $props.id();

    const sizes = {
        sm: 'max-w-sm',
        md: 'max-w-lg',
        lg: 'max-w-2xl',
        xl: 'max-w-4xl',
        full: 'max-w-full',
    };

    // A native modal dialog keeps the focus inside and makes the page behind it inert.
    // The element leaves the page before it is closed, so the focus is returned here.
    function open(dialog) {
        const opener = document.activeElement;

        dialog.showModal();

        return () => opener?.focus({ preventScroll: true });
    }

    function handleCancel(event) {
        event.preventDefault();

        if (closeOnEscape) onclose();
    }

    function handleBackdropClick(event) {
        if (closeOnClickOutside && event.target === event.currentTarget) onclose();
    }
</script>

{#if show}
    <!-- The close button and Escape are the keyboard alternatives for the backdrop click. -->
    <dialog
        {@attach open}
        transition:fade={{ duration: 150 }}
        class="fixed inset-0 m-0 flex h-dvh max-h-none w-full max-w-none items-end justify-center overflow-y-auto bg-black/50 p-4 backdrop:bg-transparent sm:items-center"
        aria-labelledby={showHeader && title ? titleId : undefined}
        aria-label={showHeader ? undefined : title || undefined}
        oncancel={handleCancel}
        onclose={() => show && onclose()}
        onclick={handleBackdropClick}
    >
        <div
            in:fly={{ y: 30, duration: 200 }}
            class="my-auto w-full overflow-hidden rounded-lg bg-white text-left text-gray-900 shadow-xl {sizes[
                size
            ]} {className}"
        >
            {#if showHeader}
                <div class="border-b border-gray-200 px-4 py-4 sm:px-6">
                    <div class="flex items-center justify-between gap-4">
                        <h2 class="text-lg font-semibold text-gray-900" id={titleId}>{title}</h2>
                        {#if showClose}
                            <button
                                type="button"
                                class="rounded-md p-1 text-gray-400 transition-colors hover:text-gray-600"
                                aria-label="Close"
                                onclick={onclose}
                            >
                                <i class="fas fa-times text-lg" aria-hidden="true"></i>
                            </button>
                        {/if}
                    </div>
                    {@render header?.()}
                </div>
            {/if}

            <div class="px-4 py-5 sm:p-6 {scrollable ? 'max-h-[60vh] overflow-y-auto' : ''}">
                {@render children?.()}
            </div>

            {#if showFooter && footer}
                <div
                    class="flex flex-col gap-2 border-t border-gray-200 bg-gray-50 px-4 py-3 sm:flex-row-reverse sm:px-6"
                >
                    {@render footer()}
                </div>
            {/if}
        </div>
    </dialog>
{/if}
