<script>
    import TextInput from './TextInput.svelte';

    let { value = $bindable(''), showStrength = false, autocomplete = 'current-password', ...rest } = $props();

    let visible = $state(false);

    const levels = [
        { max: 25, label: 'Weak', color: 'bg-red-500' },
        { max: 50, label: 'Fair', color: 'bg-orange-500' },
        { max: 75, label: 'Good', color: 'bg-yellow-500' },
        { max: 100, label: 'Strong', color: 'bg-green-500' },
    ];

    let strength = $derived.by(() => {
        const checks = [
            value.length >= 8,
            value.length >= 12,
            /[a-z]/.test(value),
            /[A-Z]/.test(value),
            /[0-9]/.test(value),
            /[^a-zA-Z0-9]/.test(value),
        ];
        const score = (checks.filter(Boolean).length / checks.length) * 100;

        return { score, ...levels.find((level) => score <= level.max) };
    });
</script>

<div>
    <TextInput
        bind:value
        type={visible ? 'text' : 'password'}
        icon="fas fa-lock"
        placeholder="••••••••"
        {autocomplete}
        {...rest}
    >
        {#snippet trailing()}
            <button
                type="button"
                onclick={() => (visible = !visible)}
                class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 transition-colors hover:text-gray-600"
                aria-label={visible ? 'Hide password' : 'Show password'}
            >
                <i class="fas {visible ? 'fa-eye-slash' : 'fa-eye'}" aria-hidden="true"></i>
            </button>
        {/snippet}
    </TextInput>

    {#if showStrength && value}
        <div class="mt-2">
            <div class="mb-1 flex items-center justify-between text-xs">
                <span class="text-gray-600">Password strength</span>
                <span class="font-medium text-gray-700">{strength.label}</span>
            </div>
            <div class="h-1.5 overflow-hidden rounded-full bg-gray-200">
                <div class="h-full transition-all duration-300 {strength.color}" style="width: {strength.score}%"></div>
            </div>
        </div>
    {/if}
</div>
