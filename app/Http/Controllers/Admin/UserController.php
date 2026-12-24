<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    private const array SORTABLE = ['name', 'email', 'is_active', 'created_at'];

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', User::class);

        $actor = $request->user();
        $search = $request->string('search')->trim()->toString();
        $role = $request->string('role')->toString();
        $sortField = in_array($request->input('sort_field'), self::SORTABLE, true) ? $request->input('sort_field') : 'created_at';
        $sortOrder = $request->input('sort_order') === 'asc' ? 'asc' : 'desc';
        $perPage = $this->perPage($request);

        $users = User::query()
            ->with('roles.permissions', 'permissions')
            ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $query) => $query
                ->whereLike('name', "%{$search}%")
                ->orWhereLike('email', "%{$search}%")))
            ->when($role !== '', fn (Builder $query) => $query->whereRelation('roles', 'name', $role))
            ->when($request->filled('is_active'), fn (Builder $query) => $query->where('is_active', $request->boolean('is_active')))
            ->orderBy($sortField, $sortOrder)
            ->orderBy('id', $sortOrder)
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'role' => $user->getRoleNames()->first(),
                'is_active' => $user->is_active,
                'email_verified_at' => $user->email_verified_at,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
                'can' => [
                    'edit' => $actor->can('update', $user),
                    'delete' => $actor->can('delete', $user),
                ],
            ]);

        return Inertia::render('Dashboard/Admin/Users/Index', [
            'users' => $users,
            'filters' => [
                'search' => $search,
                'role' => $role,
                'is_active' => $request->filled('is_active') ? (string) $request->integer('is_active') : '',
                'sort_field' => $sortField,
                'sort_order' => $sortOrder,
                'per_page' => $perPage,
            ],
            'availableRoles' => Role::orderBy('name')->pluck('name'),
            'perPageOptions' => config('starterkit.per_page_options'),
        ]);
    }

    public function create(Request $request): Response
    {
        $this->authorize('create', User::class);

        return Inertia::render('Dashboard/Admin/Users/Create', [
            'availableRoles' => $request->user()->assignableRoles(),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        DB::transaction(function () use ($request): void {
            User::create($request->userAttributes())->assignRole($request->validated('role'));
        });

        return to_route('admin.users.index')->with('success', __('User created successfully.'));
    }

    public function edit(Request $request, User $user): Response
    {
        $this->authorize('update', $user);

        $isSelf = $request->user()->is($user);

        return Inertia::render('Dashboard/Admin/Users/Edit', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->getRoleNames()->first(),
                'is_active' => $user->is_active,
            ],
            'isSelf' => $isSelf,
            'availableRoles' => $isSelf ? $user->getRoleNames() : $request->user()->assignableRoles(),
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        DB::transaction(function () use ($request, $user): void {
            $user->update($request->userAttributes());
            $user->syncRoles([$request->validated('role')]);
        });

        return to_route('admin.users.index')->with('success', __('User updated successfully.'));
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        $user->delete();

        return back()->with('success', __('User deleted successfully.'));
    }
}
