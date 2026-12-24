<?php

namespace Tests\Feature\Auth;

use App\Enums\RoleName;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Fortify registers its routes at boot, so the feature is enabled before that.
        $_ENV['AUTH_EMAIL_VERIFICATION'] = 'true';

        parent::setUp();
    }

    protected function tearDown(): void
    {
        unset($_ENV['AUTH_EMAIL_VERIFICATION']);

        parent::tearDown();
    }

    public function test_unverified_users_have_to_verify_their_email_first(): void
    {
        Notification::fake();
        $user = $this->userWithRole(RoleName::Member, ['email_verified_at' => null]);
        $this->actingAs($user);

        $this->get('/dashboard')->assertRedirect('/email/verify');
        $this->get('/email/verify')->assertInertia(fn (Assert $page) => $page->component('Auth/VerifyEmail'));

        $this->post('/email/verification-notification')->assertSessionHas('status', 'verification-link-sent');
        Notification::assertSentTo($user, VerifyEmail::class);

        // Back to the page the user asked for in the first place.
        $this->get($this->verificationUrl($user->id, $user->email))->assertRedirect('/dashboard');
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->get('/dashboard')->assertOk();
    }

    public function test_a_link_for_another_email_is_rejected(): void
    {
        $user = $this->userWithRole(RoleName::Member, ['email_verified_at' => null]);

        $this->actingAs($user)->get($this->verificationUrl($user->id, 'other@example.com'))->assertForbidden();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    private function verificationUrl(int $id, string $email): string
    {
        return URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $id, 'hash' => sha1($email)]);
    }
}
