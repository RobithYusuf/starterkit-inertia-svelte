<script>
    import { fly } from 'svelte/transition';
    import { alertStore } from '@/Stores/alertStore.svelte.js';

    const styles = {
        success: 'border-green-200 bg-green-50 text-green-800',
        error: 'border-red-200 bg-red-50 text-red-800',
        warning: 'border-yellow-200 bg-yellow-50 text-yellow-800',
        info: 'border-blue-200 bg-blue-50 text-blue-800',
    };

    const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle',
        warning: 'fas fa-exclamation-triangle',
        info: 'fas fa-info-circle',
    };

    const positions = {
        'top-right': 'top-4 right-4 items-end',
        'top-left': 'top-4 left-4 items-start',
        'top-center': 'top-4 left-1/2 -translate-x-1/2 items-center',
        'bottom-right': 'bottom-4 right-4 items-end',
        'bottom-left': 'bottom-4 left-4 items-start',
        'bottom-center': 'bottom-4 left-1/2 -translate-x-1/2 items-center',
    };

    let position = $derived(alertStore.position);

    let motion = $derived.by(() => {
        if (position.includes('right')) return { x: 300 };
        if (position.includes('left')) return { x: -300 };

        return { y: position.includes('top') ? -50 : 50 };
    });
</script>

<div
    class="pointer-events-none fixed z-[9999] flex flex-col gap-2 {positions[position] ?? positions['top-center']}"
    aria-live="polite"
>
    {#each alertStore.alerts as alert (alert.id)}
        <div
            transition:fly={{ ...motion, duration: 300 }}
            class="pointer-events-auto flex w-80 max-w-[calc(100vw-2rem)] items-start rounded-lg border p-4 shadow-lg {styles[
                alert.type
            ]}"
            role={alert.type === 'error' ? 'alert' : 'status'}
        >
            <i class="{icons[alert.type]} mt-0.5 mr-3" aria-hidden="true"></i>
            <p class="min-w-0 flex-1 text-sm wrap-break-word">{alert.message}</p>
            <button
                type="button"
                onclick={() => alertStore.remove(alert.id)}
                class="ml-3 opacity-60 transition-opacity hover:opacity-100"
                aria-label="Dismiss"
            >
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
    {/each}
</div>
