<?php

namespace Tests\Feature\Auth;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class TwoFactorTest extends TestCase
{
    use RefreshDatabase;

    private function enableTwoFactor(User $user): void
    {
        $user->forceFill([
            'two_factor_secret' => encrypt(app(Google2FA::class)->generateSecretKey()),
            'two_factor_recovery_codes' => encrypt(json_encode(['recovery-code-1', 'recovery-code-2'])),
            'two_factor_confirmed_at' => now(),
        ])->save();
    }

    public function test_the_settings_page_requires_password_confirmation(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Member))
            ->get('/profile/two-factor')
            ->assertRedirect('/user/confirm-password');

        $this->get('/user/confirm-password')
            ->assertInertia(fn (Assert $page) => $page->component('Auth/ConfirmPassword'));
        $this->post('/user/confirm-password', ['password' => 'password'])->assertRedirect('/profile/two-factor');
        $this->get('/profile/two-factor')->assertOk();
    }

    public function test_two_factor_authentication_can_be_enabled_and_disabled(): void
    {
        $user = $this->userWithRole(RoleName::Member);
        $this->actingAs($user)->withSession(['auth.password_confirmed_at' => time()]);

        $this->post('/user/two-factor-authentication')->assertSessionHasNoErrors();
        $this->assertFalse($user->fresh()->hasEnabledTwoFactorAuthentication());

        $secret = decrypt($user->fresh()->two_factor_secret);
        $this->get('/profile/two-factor')->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard/TwoFactor')
            ->where('pending', true)
            ->where('secretKey', $secret)
            ->where('recoveryCodes', []));

        $this->post('/user/confirmed-two-factor-authentication', [
            'code' => app(Google2FA::class)->getCurrentOtp($secret),
        ])->assertSessionHasNoErrors();
        $this->assertTrue($user->fresh()->hasEnabledTwoFactorAuthentication());

        $this->get('/profile/two-factor')->assertInertia(fn (Assert $page) => $page
            ->where('enabled', true)
            ->where('secretKey', null)
            ->has('recoveryCodes', 8));

        $this->delete('/user/two-factor-authentication');
        $this->assertFalse($user->fresh()->hasEnabledTwoFactorAuthentication());
    }

    public function test_login_requires_a_code_when_enabled(): void
    {
        $user = $this->userWithRole(RoleName::Member);
        $this->enableTwoFactor($user);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/two-factor-challenge');
        $this->assertGuest();
        $this->get('/two-factor-challenge')
            ->assertInertia(fn (Assert $page) => $page->component('Auth/TwoFactorChallenge'));

        $this->post('/two-factor-challenge', ['code' => '000000'])->assertSessionHasErrors('code');
        $this->assertGuest();

        $this->post('/two-factor-challenge', [
            'code' => app(Google2FA::class)->getCurrentOtp(decrypt($user->two_factor_secret)),
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_a_recovery_code_works_only_once(): void
    {
        $user = $this->userWithRole(RoleName::Member);
        $this->enableTwoFactor($user);

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $this->post('/two-factor-challenge', ['recovery_code' => 'recovery-code-1'])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->assertNotContains('recovery-code-1', $user->fresh()->recoveryCodes());
    }

    public function test_secrets_are_never_serialized(): void
    {
        $user = $this->userWithRole(RoleName::Member);
        $this->enableTwoFactor($user);

        $this->assertArrayNotHasKey('two_factor_secret', $user->toArray());
        $this->assertArrayNotHasKey('two_factor_recovery_codes', $user->toArray());
    }
}
