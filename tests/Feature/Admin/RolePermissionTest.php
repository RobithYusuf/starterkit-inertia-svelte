<?php

namespace Tests\Feature\Admin;

use App\Enums\PermissionName;
use App\Enums\RoleName;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    private function role(RoleName $name): Role
    {
        return Role::findByName($name->value);
    }

    public function test_only_super_admins_can_manage_roles_and_permissions(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Admin));

        $this->get('/admin/roles')->assertForbidden();
        $this->post('/admin/roles', ['name' => 'editor'])->assertForbidden();
        $this->get('/admin/permissions')->assertForbidden();

        $this->actingAs(User::factory()->withRole(RoleName::SuperAdmin)->create());

        $this->get('/admin/roles')->assertInertia(fn (Assert $page) => $page->has('roles.data', 3));
        $this->get('/admin/permissions')->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard/Admin/Permissions/Index')
            ->has('roles', 3)
            ->has('permissionGroups'));
    }

    public function test_a_role_can_be_created_updated_and_deleted(): void
    {
        $this->actingAs($this->userWithRole(RoleName::SuperAdmin));

        $this->post('/admin/roles', ['name' => 'editor', 'permissions' => ['user.view']])->assertRedirect('/admin/roles');
        $role = Role::findByName('editor');
        $this->assertTrue($role->hasPermissionTo('user.view'));

        $this->put("/admin/roles/{$role->id}", ['name' => 'content editor', 'permissions' => []])->assertRedirect('/admin/roles');
        $this->assertSame('content editor', $role->fresh()->name);
        $this->assertCount(0, $role->fresh()->permissions);

        $this->delete("/admin/roles/{$role->id}")->assertSessionHas('success');
        $this->assertModelMissing($role);
    }

    public function test_system_roles_cannot_be_renamed_or_deleted(): void
    {
        $this->actingAs($this->userWithRole(RoleName::SuperAdmin));
        $member = $this->role(RoleName::Member);

        $this->put("/admin/roles/{$member->id}", ['name' => 'customer'])->assertSessionHasErrors('name');
        $this->delete("/admin/roles/{$member->id}")->assertSessionHas('error');

        $this->assertSame('member', $member->fresh()->name);
    }

    public function test_the_super_admin_role_cannot_lose_permissions(): void
    {
        $this->actingAs($this->userWithRole(RoleName::SuperAdmin));
        $role = $this->role(RoleName::SuperAdmin);
        $permission = Permission::findByName('user.view');

        $this->put("/admin/roles/{$role->id}", ['name' => 'super-admin', 'permissions' => []])->assertSessionHas('error');
        $this->put("/admin/permissions/{$permission->id}/roles/{$role->id}", ['enabled' => false])->assertSessionHas('error');

        $this->assertCount(count(PermissionName::cases()), $role->fresh()->permissions);
    }

    public function test_a_role_in_use_cannot_be_deleted(): void
    {
        $this->actingAs($this->userWithRole(RoleName::SuperAdmin));
        User::factory()->withRole('editor')->create();
        $role = Role::findByName('editor');

        $this->delete("/admin/roles/{$role->id}")->assertSessionHas('error');

        $this->assertModelExists($role);
    }

    public function test_a_permission_can_be_toggled_for_a_role(): void
    {
        $this->actingAs($this->userWithRole(RoleName::SuperAdmin));
        $role = $this->role(RoleName::Member);
        $permission = Permission::findByName('user.view');
        $url = "/admin/permissions/{$permission->id}/roles/{$role->id}";

        $this->put($url, ['enabled' => true])->assertSessionHas('success');
        $this->assertTrue($role->fresh()->hasPermissionTo('user.view'));

        $this->put($url, ['enabled' => false])->assertSessionHas('success');
        $this->assertFalse($role->fresh()->hasPermissionTo('user.view'));
    }

    public function test_permissions_can_be_created_but_system_permissions_cannot_be_deleted(): void
    {
        $this->actingAs($this->userWithRole(RoleName::SuperAdmin));

        $this->post('/admin/permissions', ['name' => 'Invalid Name'])->assertSessionHasErrors('name');
        $this->post('/admin/permissions', ['name' => 'blog-post.publish_now', 'roles' => ['admin']])->assertSessionHasNoErrors();

        $permission = Permission::findByName('blog-post.publish_now');
        $this->assertTrue($this->role(RoleName::Admin)->hasPermissionTo($permission));

        $this->delete("/admin/permissions/{$permission->id}")->assertSessionHas('success');
        $this->delete('/admin/permissions/'.Permission::findByName('user.view')->id)->assertSessionHas('error');
        $this->assertDatabaseHas('permissions', ['name' => 'user.view']);
    }

    public function test_the_seeder_can_run_again_without_undoing_changes(): void
    {
        $this->userWithRole(RoleName::Admin);
        $this->role(RoleName::Admin)->revokePermissionTo('user.delete');
        Permission::findByName('user.edit')->delete();

        $this->seed(RolePermissionSeeder::class);

        $admin = $this->role(RoleName::Admin)->fresh();
        $this->assertFalse($admin->hasPermissionTo('user.delete'));
        $this->assertTrue($admin->hasPermissionTo('user.edit'));
    }
}
