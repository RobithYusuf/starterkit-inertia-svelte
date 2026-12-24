<script>
    import Avatar from '@/Components/UI/Avatar.svelte';
    import Badge from '@/Components/UI/Badge.svelte';
    import { formatCurrency, formatDate, formatNumber } from '@/Utils/formatters.js';

    let { value, type = 'text', row = {}, badgeVariants = {} } = $props();

    let isEmpty = $derived(value === null || value === undefined || value === '');
</script>

{#if type === 'user'}
    <div class="flex items-center gap-3">
        <Avatar name={row.name} src={row.avatar} size="sm" />
        <div class="min-w-0">
            <p class="font-medium text-gray-900">{row.name}</p>
            <p class="text-xs text-gray-500">{row.email}</p>
        </div>
    </div>
{:else if type === 'status'}
    <Badge variant={value ? 'success' : 'danger'} size="sm">{value ? 'Active' : 'Inactive'}</Badge>
{:else if isEmpty}
    <span class="text-gray-400">-</span>
{:else if type === 'badge'}
    <Badge variant={badgeVariants[value] ?? 'default'} size="sm">{value}</Badge>
{:else if type === 'date'}
    <span class="whitespace-nowrap text-gray-600">{formatDate(value)}</span>
{:else if type === 'currency'}
    <span class="font-medium tabular-nums">{formatCurrency(value)}</span>
{:else if type === 'number'}
    <span class="font-medium tabular-nums">{formatNumber(value)}</span>
{:else}
    {value}
{/if}
