<?php

namespace Tests\Feature\Admin;

use App\Enums\PermissionName;
use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => RoleName::Member->value,
            'is_active' => true,
            ...$overrides,
        ];
    }

    public function test_guests_and_members_cannot_access_the_admin_area(): void
    {
        $this->get('/admin/users')->assertRedirect('/login');

        $this->actingAs($this->userWithRole(RoleName::Member));

        foreach (['/admin/dashboard', '/admin/users', '/admin/roles', '/admin/permissions'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_the_list_can_be_searched_filtered_and_sorted(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Admin, ['name' => 'Admin']));
        User::factory()->withRole(RoleName::Member)->create(['name' => 'Alice Wonder']);
        User::factory()->withRole(RoleName::Member)->inactive()->create(['name' => 'Bob Wonder']);

        $this->get('/admin/users?search=wonder&role=member&sort_field=name&sort_order=desc')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard/Admin/Users/Index')
                ->has('users.data', 2)
                ->where('users.data.0.name', 'Bob Wonder')
                ->missing('users.data.0.password')
                ->missing('users.data.0.two_factor_secret'));

        $this->get('/admin/users?is_active=0')->assertInertia(fn (Assert $page) => $page
            ->has('users.data', 1)
            ->where('filters.is_active', '0'));
    }

    public function test_invalid_list_parameters_are_ignored(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Admin))
            ->get('/admin/users?sort_field=password&sort_order=sideways&per_page=100000')
            ->assertInertia(fn (Assert $page) => $page
                ->where('filters.sort_field', 'created_at')
                ->where('filters.sort_order', 'desc')
                ->where('filters.per_page', 10));
    }

    public function test_an_admin_can_create_a_user(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Admin))
            ->post('/admin/users', $this->payload())
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/users');

        $user = User::firstWhere('email', 'jane@example.com');
        $this->assertTrue($user->hasRole(RoleName::Member));
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_custom_roles_can_be_assigned(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Admin));
        Role::create(['name' => 'editor'])->givePermissionTo(PermissionName::ProfileView);

        $this->post('/admin/users', $this->payload(['role' => 'editor']))->assertSessionHasNoErrors();

        $this->assertTrue(User::firstWhere('email', 'jane@example.com')->hasRole('editor'));
    }

    public function test_an_admin_cannot_grant_more_access_than_they_have(): void
    {
        $admin = $this->userWithRole(RoleName::Admin);
        $member = User::factory()->withRole(RoleName::Member)->create();
        $this->actingAs($admin);

        $this->post('/admin/users', $this->payload(['role' => 'super-admin']))->assertSessionHasErrors('role');
        $this->put("/admin/users/{$member->id}", $this->payload(['role' => 'super-admin']))->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'jane@example.com']);
        $this->assertFalse($member->fresh()->isSuperAdmin());
        $this->get('/admin/users/create')->assertInertia(fn (Assert $page) => $page
            ->where('availableRoles', ['admin', 'member']));
    }

    public function test_an_admin_cannot_manage_a_super_admin(): void
    {
        $admin = $this->userWithRole(RoleName::Admin);
        $superAdmin = User::factory()->withRole(RoleName::SuperAdmin)->create(['email' => 'root@example.com']);
        $this->actingAs($admin);

        $this->get("/admin/users/{$superAdmin->id}/edit")->assertForbidden();
        $this->put("/admin/users/{$superAdmin->id}", $this->payload())->assertForbidden();
        $this->delete("/admin/users/{$superAdmin->id}")->assertForbidden();

        $this->assertSame('root@example.com', $superAdmin->fresh()->email);
    }

    public function test_users_cannot_change_their_own_role_or_deactivate_themselves(): void
    {
        $superAdmin = $this->userWithRole(RoleName::SuperAdmin);
        $this->actingAs($superAdmin);

        $this->put("/admin/users/{$superAdmin->id}", $this->payload(['role' => 'member']))->assertSessionHasErrors('role');
        $this->put("/admin/users/{$superAdmin->id}", $this->payload(['role' => 'super-admin', 'is_active' => false]))
            ->assertSessionHasErrors('is_active');
        $this->delete("/admin/users/{$superAdmin->id}")->assertForbidden();

        $this->assertTrue($superAdmin->fresh()->isSuperAdmin());
        $this->assertTrue($superAdmin->fresh()->is_active);
    }

    public function test_the_password_is_kept_when_left_empty(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Admin));
        $member = User::factory()->withRole(RoleName::Member)->create();

        $this->put("/admin/users/{$member->id}", $this->payload(['password' => '', 'password_confirmation' => '']))
            ->assertSessionHasNoErrors();

        $this->assertSame('jane@example.com', $member->fresh()->email);
        $this->assertTrue(Hash::check('password', $member->fresh()->password));
    }

    public function test_an_admin_can_delete_a_member(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Admin));
        $member = User::factory()->withRole(RoleName::Member)->create();

        $this->delete("/admin/users/{$member->id}")->assertRedirect();

        $this->assertModelMissing($member);
    }

    public function test_permissions_removed_in_the_matrix_take_effect(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Admin));
        Role::findByName(RoleName::Admin->value)->revokePermissionTo(PermissionName::UserCreate);

        $this->get('/admin/users')->assertOk();
        $this->get('/admin/users/create')->assertForbidden();
        $this->post('/admin/users', $this->payload())->assertForbidden();
    }
}
