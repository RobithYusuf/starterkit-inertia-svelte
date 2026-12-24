<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_profile_page_only_exposes_safe_attributes(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Member))
            ->get('/profile')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard/Profile')
                ->missing('user.password')
                ->missing('user.two_factor_secret')
                ->missing('user.two_factor_recovery_codes'));
    }

    public function test_changing_the_email_requires_verification_again(): void
    {
        $user = $this->userWithRole(RoleName::Member);
        $this->actingAs($user);

        $this->put('/profile', ['name' => 'New Name', 'email' => $user->email])->assertSessionHasNoErrors();
        $this->assertNotNull($user->fresh()->email_verified_at);

        $this->put('/profile', ['name' => 'New Name', 'email' => 'New@Example.com'])->assertSessionHasNoErrors();
        $this->assertSame('new@example.com', $user->fresh()->email);
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_the_role_and_status_cannot_be_changed_from_the_profile(): void
    {
        $user = $this->userWithRole(RoleName::Member);

        $this->actingAs($user)->put('/profile', [
            'name' => 'Jane',
            'email' => $user->email,
            'role' => 'super-admin',
            'is_active' => false,
        ]);

        $this->assertSame(['member'], $user->fresh()->getRoleNames()->all());
        $this->assertTrue($user->fresh()->is_active);
    }

    public function test_the_email_must_be_unique(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs($this->userWithRole(RoleName::Member))
            ->put('/profile', ['name' => 'Jane', 'email' => 'TAKEN@example.com'])
            ->assertSessionHasErrors('email');
    }

    public function test_changing_the_password_requires_the_current_one(): void
    {
        $user = $this->userWithRole(RoleName::Member);
        $this->actingAs($user);
        $new = ['password' => 'new-password', 'password_confirmation' => 'new-password'];

        $this->put('/profile/password', ['current_password' => 'wrong', ...$new])->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('password', $user->fresh()->password));

        $this->put('/profile/password', ['current_password' => 'password', ...$new])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
        $this->get('/profile')->assertOk();
    }

    public function test_guessing_the_current_password_is_rate_limited(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Member));

        foreach (range(1, 6) as $attempt) {
            $this->put('/profile/password', ['current_password' => 'wrong'])->assertSessionHasErrors('current_password');
        }

        $this->put('/profile/password', ['current_password' => 'wrong'])->assertTooManyRequests();
    }

    public function test_other_devices_are_logged_out_after_a_password_change(): void
    {
        $user = $this->userWithRole(RoleName::Member);
        $this->actingAs($user)->get('/profile')->assertOk();

        // The password is changed on another device.
        User::find($user->id)->update(['password' => 'changed-elsewhere']);
        $this->app['auth']->guard('web')->setUser($user->fresh());

        $this->get('/profile')->assertRedirect('/login');
    }
}
