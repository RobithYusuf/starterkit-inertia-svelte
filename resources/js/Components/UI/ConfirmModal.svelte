<script>
    import Button from './Button.svelte';
    import Modal from './Modal.svelte';

    // "message" is always rendered as text. Pass children to use markup.
    let {
        show = false,
        title = 'Confirm',
        message = 'Are you sure?',
        confirmLabel = 'Confirm',
        cancelLabel = 'Cancel',
        confirmType = 'primary',
        isLoading = false,
        oncancel = () => {},
        onconfirm = () => {},
        children,
    } = $props();

    function cancel() {
        if (!isLoading) oncancel();
    }
</script>

<Modal {show} {title} showClose={false} onclose={cancel}>
    <div class="flex items-start gap-4">
        <div
            class="flex size-10 shrink-0 items-center justify-center rounded-full {confirmType === 'danger'
                ? 'bg-red-100 text-red-600'
                : 'bg-primary-100 text-primary-600'}"
        >
            <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
        </div>
        <div class="min-w-0 pt-2 text-sm wrap-break-word text-gray-600">
            {#if children}
                {@render children()}
            {:else}
                {message}
            {/if}
        </div>
    </div>

    {#snippet footer()}
        <Button variant={confirmType} onclick={onconfirm} loading={isLoading}>{confirmLabel}</Button>
        <Button variant="secondary" onclick={cancel} disabled={isLoading}>{cancelLabel}</Button>
    {/snippet}
</Modal>
