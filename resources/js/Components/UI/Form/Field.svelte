<script>
    // Label, hint and error message around a form control.
    let { id, label = '', required = false, error = '', hint = '', children } = $props();
</script>

<div>
    {#if label}
        <label for={id} class="mb-1 block text-sm font-medium text-gray-700">
            {label}
            {#if required}
                <span class="text-red-500" aria-hidden="true">*</span>
            {/if}
        </label>
    {/if}

    {@render children()}

    {#if error}
        <p id="{id}-message" class="mt-1 text-sm text-red-600">{error}</p>
    {:else if hint}
        <p id="{id}-message" class="mt-1 text-sm text-gray-500">{hint}</p>
    {/if}
</div>
