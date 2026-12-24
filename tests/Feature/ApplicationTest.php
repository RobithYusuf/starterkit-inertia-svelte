<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_errors_are_rendered_with_the_inertia_error_page(): void
    {
        config(['app.debug' => false]);
        Route::get('/broken', fn () => throw new \RuntimeException('Secret details'))->middleware('web');

        $this->get('/does-not-exist')
            ->assertNotFound()
            ->assertInertia(fn (Assert $page) => $page->component('Error')->where('status', 404));
        $this->get('/broken')
            ->assertInternalServerError()
            ->assertDontSee('Secret details')
            ->assertInertia(fn (Assert $page) => $page->component('Error')->where('status', 500));
        $this->getJson('/does-not-exist')->assertNotFound()->assertJsonStructure(['message']);
    }

    public function test_flash_messages_are_forwarded_as_inertia_flash_data(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Member))->withSession(['success' => 'Saved.']);

        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page->hasFlash('success', 'Saved.'));
    }

    public function test_security_headers_are_sent(): void
    {
        config(['app.debug' => false]);

        $response = $this->get('/login')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $this->assertStringContainsString("script-src 'self' 'nonce-", $response->headers->get('Content-Security-Policy'));
    }

    public function test_every_page_renders_an_existing_component(): void
    {
        $guestPages = [
            '/login' => 'Auth/Login',
            '/register' => 'Auth/Register',
            '/forgot-password' => 'Auth/ForgotPassword',
            '/reset-password/token?email=jane@example.com' => 'Auth/ResetPassword',
        ];

        foreach ($guestPages as $url => $component) {
            $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page->component($component));
        }

        $member = $this->userWithRole(RoleName::Member);
        $superAdmin = $this->userWithRole(RoleName::SuperAdmin);
        $customRole = Role::create(['name' => 'editor']);

        $memberPages = [
            '/dashboard' => 'Dashboard/Member/Index',
            '/profile' => 'Dashboard/Profile',
            '/profile/two-factor' => 'Dashboard/TwoFactor',
            '/sessions' => 'Dashboard/Sessions',
            '/user/confirm-password' => 'Auth/ConfirmPassword',
        ];
        $adminPages = [
            '/admin/dashboard' => 'Dashboard/Admin/Index',
            '/admin/users' => 'Dashboard/Admin/Users/Index',
            '/admin/users/create' => 'Dashboard/Admin/Users/Create',
            "/admin/users/{$member->id}/edit" => 'Dashboard/Admin/Users/Edit',
            '/admin/roles' => 'Dashboard/Admin/Roles/Index',
            '/admin/roles/create' => 'Dashboard/Admin/Roles/Create',
            "/admin/roles/{$customRole->getKey()}/edit" => 'Dashboard/Admin/Roles/Edit',
            '/admin/permissions' => 'Dashboard/Admin/Permissions/Index',
            '/admin/permissions/create' => 'Dashboard/Admin/Permissions/Create',
            '/admin/profile' => 'Dashboard/Profile',
            '/admin/profile/two-factor' => 'Dashboard/TwoFactor',
            '/admin/sessions' => 'Dashboard/Sessions',
        ];

        foreach ([[$member, $memberPages], [$superAdmin, $adminPages]] as [$user, $pages]) {
            $this->flushSession()->actingAs($user)->withSession(['auth.password_confirmed_at' => time()]);

            foreach ($pages as $url => $component) {
                $this->get($url)->assertOk()->assertInertia(fn (Assert $page) => $page
                    ->component($component)
                    ->has('auth.user.permissions'));
            }
        }
    }

    public function test_a_super_admin_can_be_created_from_the_console(): void
    {
        $this->artisan('user:create-super-admin', ['--name' => 'Root', '--email' => 'Root@Example.com'])
            ->expectsQuestion('Password', 'password123')
            ->assertSuccessful();

        $this->assertTrue(User::firstWhere('email', 'root@example.com')->isSuperAdmin());
    }

    public function test_demo_users_are_only_seeded_when_enabled(): void
    {
        config(['starterkit.seed_demo_users' => false]);
        $this->seed();
        $this->assertDatabaseCount('users', 0);

        config(['starterkit.seed_demo_users' => true]);
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('users', 53);
        $this->assertTrue(User::firstWhere('email', 'superadmin@example.com')->isSuperAdmin());
    }
}
