<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoleRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Only super admins can reach this controller, see routes/web.php.
 */
class RoleController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->toString();
        $perPage = $this->perPage($request);

        $roles = Role::query()
            ->with('permissions')
            ->withCount('users')
            ->when($search !== '', fn (Builder $query) => $query->whereLike('name', "%{$search}%"))
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn (Role $role): array => [
                'id' => $role->id,
                'name' => $role->name,
                'is_super_admin' => $role->name === RoleName::SuperAdmin->value,
                'is_protected' => RoleName::isProtected($role->name),
                'permissions' => $role->permissions->pluck('name'),
                'users_count' => (int) $role->getAttribute('users_count'),
                'created_at' => $role->created_at,
            ]);

        return Inertia::render('Dashboard/Admin/Roles/Index', [
            'roles' => $roles,
            'filters' => ['search' => $search, 'per_page' => $perPage],
            'perPageOptions' => config('starterkit.per_page_options'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Dashboard/Admin/Roles/Create', [
            'permissionGroups' => $this->permissionGroups(),
        ]);
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            Role::create(['name' => $request->validated('name')])
                ->syncPermissions($request->validated('permissions', []));
        });

        return to_route('admin.roles.index')->with('success', __('Role created successfully.'));
    }

    public function edit(Role $role): Response
    {
        return Inertia::render('Dashboard/Admin/Roles/Edit', [
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
                'is_super_admin' => $role->name === RoleName::SuperAdmin->value,
                'is_protected' => RoleName::isProtected($role->name),
                'permissions' => $role->permissions->pluck('name'),
            ],
            'permissionGroups' => $this->permissionGroups(),
        ]);
    }

    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        if ($role->name === RoleName::SuperAdmin->value) {
            return back()->with('error', __('The super admin role always has every permission and cannot be changed.'));
        }

        DB::transaction(function () use ($request, $role): void {
            $role->update(['name' => $request->validated('name')]);
            $role->syncPermissions($request->validated('permissions', []));
        });

        return to_route('admin.roles.index')->with('success', __('Role updated successfully.'));
    }

    public function destroy(Role $role): RedirectResponse
    {
        if (RoleName::isProtected($role->name)) {
            return back()->with('error', __('System roles cannot be deleted.'));
        }

        if ($role->users()->exists()) {
            return back()->with('error', __('This role is still assigned to users.'));
        }

        $role->delete();

        return back()->with('success', __('Role deleted successfully.'));
    }

    /**
     * Permission names grouped by module.
     *
     * @return array<string, list<string>>
     */
    private function permissionGroups(): array
    {
        $groups = [];

        foreach (Permission::orderBy('name')->get() as $permission) {
            $groups[str($permission->name)->before('.')->toString()][] = $permission->name;
        }

        return $groups;
    }
}
