<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PermissionName;
use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PermissionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Only super admins can reach this controller, see routes/web.php.
 */
class PermissionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/Admin/Permissions/Index', [
            'roles' => Role::orderBy('name')->get()->map(fn (Role $role): array => [
                'id' => $role->id,
                'name' => $role->name,
                'is_super_admin' => $role->name === RoleName::SuperAdmin->value,
            ]),
            'permissionGroups' => $this->matrix(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Dashboard/Admin/Permissions/Create', [
            'groups' => Permission::pluck('name')
                ->map(fn (string $name): string => str($name)->before('.')->toString())
                ->unique()
                ->sort()
                ->values(),
            'roles' => Role::where('name', '!=', RoleName::SuperAdmin->value)->orderBy('name')->pluck('name'),
        ]);
    }

    public function store(PermissionRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            Permission::create(['name' => $request->validated('name')])
                ->syncRoles([RoleName::SuperAdmin->value, ...$request->validated('roles', [])]);
        });

        return to_route('admin.permissions.index')->with('success', __('Permission created successfully.'));
    }

    /**
     * Grant or revoke a single permission from the permission matrix.
     */
    public function toggle(Request $request, Permission $permission, Role $role): RedirectResponse
    {
        $enabled = $request->validate(['enabled' => ['required', 'boolean']])['enabled'];

        if ($role->name === RoleName::SuperAdmin->value) {
            return back()->with('error', __('The super admin role always has every permission and cannot be changed.'));
        }

        $enabled ? $role->givePermissionTo($permission) : $role->revokePermissionTo($permission);

        return back()->with('success', $enabled
            ? __(':permission granted to :role.', ['permission' => $permission->name, 'role' => $role->name])
            : __(':permission revoked from :role.', ['permission' => $permission->name, 'role' => $role->name]));
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        if (PermissionName::isProtected($permission->name)) {
            return back()->with('error', __('System permissions cannot be deleted.'));
        }

        $permission->delete();

        return back()->with('success', __('Permission deleted successfully.'));
    }

    /**
     * Permissions grouped by module, with the ids of the roles that have them.
     *
     * @return list<array<string, mixed>>
     */
    private function matrix(): array
    {
        return Permission::query()
            ->with('roles:id')
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Permission $permission): string => str($permission->name)->before('.')->toString())
            ->map(fn (Collection $permissions, string $group): array => [
                'name' => $group,
                'permissions' => $permissions->map(fn (Permission $permission): array => [
                    'id' => $permission->id,
                    'name' => $permission->name,
                    'action' => str($permission->name)->after('.')->toString(),
                    'role_ids' => $permission->roles->pluck('id'),
                    'is_protected' => PermissionName::isProtected($permission->name),
                ])->values(),
            ])
            ->values()
            ->all();
    }
}
