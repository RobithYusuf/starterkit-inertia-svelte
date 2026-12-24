<script>
    import { formatFileSize } from '@/Utils/formatters.js';

    const uid = $props.id();

    let {
        id = uid,
        name = '',
        accept = undefined,
        multiple = false,
        maxSize = 5,
        disabled = false,
        error = '',
        label = 'Upload files',
        hint = '',
        onchange = () => {},
    } = $props();

    let files = $state.raw([]);
    let rejected = $state('');
    let isDragging = $state(false);

    let message = $derived(error || rejected);

    function add(fileList) {
        const selected = [...fileList];
        const accepted = selected.filter((file) => file.size <= maxSize * 1024 * 1024);
        const tooLarge = selected.filter((file) => !accepted.includes(file)).map((file) => file.name);

        rejected = tooLarge.length > 0 ? `Larger than ${maxSize} MB: ${tooLarge.join(', ')}` : '';

        if (accepted.length > 0) update(multiple ? [...files, ...accepted] : accepted.slice(0, 1));
    }

    function update(newFiles) {
        files = newFiles;
        onchange(newFiles);
    }

    function handleChange(event) {
        add(event.currentTarget.files);
        // Allows selecting the same file again after it was removed.
        event.currentTarget.value = '';
    }

    function handleDrop(event) {
        event.preventDefault();
        isDragging = false;

        if (!disabled) add(event.dataTransfer.files);
    }

    function handleDragOver(event) {
        event.preventDefault();
        isDragging = !disabled;
    }
</script>

<div>
    {#if label}
        <p class="mb-2 text-sm font-medium text-gray-700">{label}</p>
    {/if}

    <label
        for={id}
        ondrop={handleDrop}
        ondragover={handleDragOver}
        ondragleave={() => (isDragging = false)}
        class="block rounded-lg border-2 border-dashed p-6 text-center transition-colors
            has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-primary-500
            {isDragging ? 'border-primary-500 bg-primary-50' : ''}
            {!isDragging && message ? 'border-red-500 bg-red-50' : ''}
            {!isDragging && !message ? 'border-gray-300 hover:border-gray-400' : ''}
            {disabled ? 'cursor-not-allowed opacity-50' : 'cursor-pointer'}"
    >
        <input {id} type="file" {name} {accept} {multiple} {disabled} onchange={handleChange} class="sr-only" />

        <i class="fas fa-cloud-upload-alt mb-3 text-3xl text-gray-400" aria-hidden="true"></i>
        <span class="block text-sm text-gray-600">
            <span class="font-medium text-primary-600">Click to upload</span> or drag and drop
        </span>
        <span class="mt-1 block text-xs text-gray-500">{hint || `Max file size: ${maxSize} MB`}</span>
    </label>

    {#if message}
        <p class="mt-1 text-sm text-red-600" role="alert">{message}</p>
    {/if}

    {#if files.length > 0}
        <ul class="mt-3 space-y-2">
            {#each files as file (file)}
                <li class="flex items-center gap-2 rounded-lg bg-gray-50 px-3 py-2 text-sm">
                    <i class="fas fa-file text-gray-400" aria-hidden="true"></i>
                    <span class="min-w-0 flex-1 truncate text-gray-700">{file.name}</span>
                    <span class="text-xs text-gray-500">{formatFileSize(file.size)}</span>
                    <button
                        type="button"
                        onclick={() => update(files.filter((other) => other !== file))}
                        class="text-gray-400 transition-colors hover:text-red-600"
                        aria-label="Remove {file.name}"
                    >
                        <i class="fas fa-times" aria-hidden="true"></i>
                    </button>
                </li>
            {/each}
        </ul>
    {/if}
</div>
