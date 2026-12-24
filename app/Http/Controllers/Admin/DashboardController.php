<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    private const array RANGES = [7, 30, 90];

    public function __invoke(Request $request): Response
    {
        $days = $request->integer('days');
        $days = in_array($days, self::RANGES, true) ? $days : self::RANGES[0];

        return Inertia::render('Dashboard/Admin/Index', [
            'stats' => fn (): array => [
                'total_users' => User::count(),
                'active_users' => User::where('is_active', true)->count(),
                'new_users' => User::where('created_at', '>=', now()->startOfMonth())->count(),
                'total_roles' => Role::count(),
            ],
            'registrations' => fn (): Collection => $this->registrations($days),
            'days' => $days,
            'ranges' => self::RANGES,
            'roleDistribution' => fn (): Collection => Role::query()
                ->withCount('users')
                ->orderByDesc('users_count')
                ->get()
                ->map(fn (Role $role): array => [
                    'name' => $role->name,
                    'count' => (int) $role->getAttribute('users_count'),
                ]),
            'recentUsers' => fn (): Collection => $request->user()->cannot('viewAny', User::class) ? collect() : User::query()
                ->with('roles')
                ->latest()
                ->latest('id')
                ->take(5)
                ->get()
                ->map(fn (User $user): array => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->getRoleNames()->first(),
                    'is_active' => $user->is_active,
                    'created_at' => $user->created_at,
                ]),
        ]);
    }

    /**
     * Number of registrations per day, including days without any.
     *
     * @return Collection<int, array{date: string, count: int}>
     */
    private function registrations(int $days): Collection
    {
        $start = CarbonImmutable::today()->subDays($days - 1);

        $counts = User::query()
            ->toBase()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->where('created_at', '>=', $start)
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'date');

        return collect(range(0, $days - 1))->map(function (int $offset) use ($start, $counts): array {
            $date = $start->addDays($offset)->toDateString();

            return ['date' => $date, 'count' => (int) ($counts[$date] ?? 0)];
        });
    }
}
