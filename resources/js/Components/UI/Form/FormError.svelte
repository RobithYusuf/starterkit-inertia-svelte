<script>
    // Pass "errors" (a form's errors object) or a single "message".
    let { errors = {}, title = 'Please fix the following errors', message = '', className = 'mb-6' } = $props();

    let messages = $derived(message ? [message] : Object.values(errors).flat().filter(Boolean));
</script>

{#if messages.length > 0}
    <div
        class="flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 {className}"
        role="alert"
    >
        <i class="fas fa-exclamation-circle mt-0.5" aria-hidden="true"></i>
        <div class="min-w-0 flex-1">
            {#if messages.length > 1}
                <p class="font-medium">{title}</p>
                <ul class="mt-1 list-inside list-disc space-y-1">
                    {#each messages as text (text)}
                        <li>{text}</li>
                    {/each}
                </ul>
            {:else}
                <p>{messages[0]}</p>
            {/if}
        </div>
    </div>
{/if}
