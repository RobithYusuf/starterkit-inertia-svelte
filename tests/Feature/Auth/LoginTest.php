<?php

namespace Tests\Feature\Auth;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_home_page_redirects_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_the_login_page_is_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Auth/Login')->where('auth.user', null));
    }

    public function test_a_member_is_sent_to_the_member_dashboard(): void
    {
        $user = $this->userWithRole(RoleName::Member);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page->component('Dashboard/Member/Index'));
    }

    public function test_an_admin_is_forwarded_to_the_admin_dashboard(): void
    {
        $user = $this->userWithRole(RoleName::Admin);

        $this->actingAs($user)->get('/dashboard')->assertRedirect('/admin/dashboard');
    }

    public function test_users_return_to_the_page_they_asked_for_unless_it_is_not_allowed(): void
    {
        $this->userWithRole(RoleName::Member, ['email' => 'member@example.com']);
        $this->userWithRole(RoleName::Admin, ['email' => 'admin@example.com']);

        $this->get('/admin/users')->assertRedirect('/login');
        $this->post('/login', ['email' => 'member@example.com', 'password' => 'password'])->assertRedirect('/dashboard');
        $this->post('/logout');

        $this->get('/admin/users')->assertRedirect('/login');
        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'password'])->assertRedirect('/admin/users');
    }

    public function test_a_signed_in_user_cannot_visit_the_login_page(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Member))->get('/login')->assertRedirect('/dashboard');
    }

    public function test_the_email_is_not_case_sensitive(): void
    {
        $user = $this->userWithRole(RoleName::Member, ['email' => 'Jane.Doe@Example.com']);

        $this->assertSame('jane.doe@example.com', $user->email);
        $this->post('/login', ['email' => 'JANE.DOE@example.com', 'password' => 'password'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_the_error_does_not_reveal_whether_the_email_exists(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors(['email' => __('auth.failed')]);
        $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'wrong'])
            ->assertSessionHasErrors(['email' => __('auth.failed')]);

        $this->assertGuest();
    }

    public function test_an_inactive_user_cannot_log_in(): void
    {
        $user = User::factory()->inactive()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => __('auth.inactive')]);

        $this->assertGuest();
    }

    public function test_the_inactive_message_is_only_shown_with_the_right_password(): void
    {
        $user = User::factory()->inactive()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors(['email' => __('auth.failed')]);
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $attempt) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => strtoupper($user->email), 'password' => 'password'])->assertTooManyRequests();
        $this->assertGuest();
    }

    public function test_a_user_deactivated_while_signed_in_is_logged_out(): void
    {
        $user = $this->userWithRole(RoleName::Member);
        $this->actingAs($user)->get('/dashboard')->assertOk();

        $user->update(['is_active' => false]);

        $this->get('/dashboard')->assertRedirect('/login')->assertSessionHas('error', __('auth.inactive'));
        $this->assertGuest();
    }

    public function test_users_can_log_out(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Member))->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
    }
}
