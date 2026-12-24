<script>
    import { Link, router } from '@inertiajs/svelte';
    import BarList from '@/Components/Dashboard/BarList.svelte';
    import ColumnChart from '@/Components/Dashboard/ColumnChart.svelte';
    import DataTable from '@/Components/Dashboard/DataTable/DataTable.svelte';
    import PageHeader from '@/Components/Dashboard/PageHeader.svelte';
    import Card from '@/Components/UI/Card.svelte';
    import StatCard from '@/Components/UI/StatCard.svelte';
    import { can, currentUser } from '@/Utils/auth.js';
    import { formatDate, formatNumber, formatPercentage } from '@/Utils/formatters.js';

    let { stats, registrations, days, ranges, roleDistribution, recentUsers } = $props();

    let loading = $state(false);

    let activeShare = $derived(stats.total_users > 0 ? (stats.active_users / stats.total_users) * 100 : 0);

    let chartData = $derived(
        registrations.map(({ date, count }) => ({
            label: formatDate(`${date}T00:00`, { month: 'short', day: 'numeric' }),
            value: count,
        })),
    );

    const columns = [
        { key: 'name', label: 'Name', type: 'user' },
        { key: 'role', label: 'Role', type: 'badge', badgeVariants: { 'super-admin': 'danger', admin: 'warning' } },
        { key: 'is_active', label: 'Status', type: 'status' },
        { key: 'created_at', label: 'Joined', type: 'date' },
    ];

    function showRange(range) {
        router.get(
            '/admin/dashboard',
            { days: range },
            {
                only: ['registrations', 'days'],
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onStart: () => (loading = true),
                onFinish: () => (loading = false),
            },
        );
    }
</script>

<PageHeader title="Dashboard" description="Welcome back, {currentUser()?.name}!" />

<div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <StatCard label="Total users" value={formatNumber(stats.total_users)} icon="fas fa-users" />
    <StatCard
        label="Active users"
        value={formatNumber(stats.active_users)}
        changeLabel="{formatPercentage(activeShare)} of all users"
        icon="fas fa-user-check"
    />
    <StatCard
        label="New users"
        value={formatNumber(stats.new_users)}
        changeLabel="Since the start of this month"
        icon="fas fa-user-plus"
    />
    <StatCard label="Roles" value={formatNumber(stats.total_roles)} icon="fas fa-user-tag" />
</div>

<div class="mb-6 grid gap-4 lg:grid-cols-3">
    <Card title="Registrations per day" padding="p-5" className="lg:col-span-2">
        {#snippet actions()}
            <div class="flex gap-1 rounded-lg bg-gray-100 p-1 text-sm font-medium">
                {#each ranges as range (range)}
                    <button
                        type="button"
                        onclick={() => showRange(range)}
                        class="rounded-md px-3 py-1 transition-colors {range === days
                            ? 'bg-white text-gray-900 shadow-sm'
                            : 'text-gray-600 hover:text-gray-900'}"
                        aria-pressed={range === days}
                    >
                        {range} days
                    </button>
                {/each}
            </div>
        {/snippet}

        <div class="pt-2 transition-opacity {loading ? 'opacity-50' : ''}">
            <ColumnChart data={chartData} title="Registrations per day" unit="new users" />
        </div>
    </Card>

    <Card title="Users per role" padding="p-5">
        <BarList items={roleDistribution.map(({ name, count }) => ({ label: name, value: count }))} />
    </Card>
</div>

{#if can('user.view')}
    <div class="mb-3 flex items-center justify-between">
        <h2 class="font-semibold text-gray-900">Recent users</h2>
        <Link href="/admin/users" class="text-sm font-medium text-primary-700 hover:underline">View all</Link>
    </div>
    <DataTable {columns} rows={recentUsers} emptyMessage="No users yet" />
{/if}
