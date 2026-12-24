<script>
    import TextInput from './TextInput.svelte';

    let { value = $bindable(''), ...rest } = $props();
</script>

<TextInput
    bind:value
    type="email"
    icon="fas fa-envelope"
    placeholder="you@example.com"
    autocomplete="email"
    maxlength="255"
    {...rest}
/>
