<?php

namespace Tests\Feature\Auth;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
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
            'email' => 'Jane@Example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            ...$overrides,
        ];
    }

    public function test_a_new_user_becomes_an_active_member(): void
    {
        $this->userWithRole(RoleName::Member);

        $this->post('/register', $this->payload())->assertRedirect('/dashboard');

        $user = User::firstWhere('email', 'jane@example.com');
        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->is_active);
        $this->assertSame([RoleName::Member->value], $user->getRoleNames()->all());
        $this->get('/dashboard')->assertOk();
    }

    public function test_the_role_cannot_be_chosen_by_the_visitor(): void
    {
        $this->post('/register', $this->payload(['role' => 'super-admin', 'is_active' => false]));

        $user = User::firstWhere('email', 'jane@example.com');
        $this->assertSame([RoleName::Member->value], $user->getRoleNames()->all());
        $this->assertTrue($user->is_active);
    }

    public function test_the_email_must_be_unique_regardless_of_case(): void
    {
        User::factory()->create(['email' => 'jane@example.com']);

        $this->post('/register', $this->payload())->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_weak_passwords_are_rejected(): void
    {
        $this->post('/register', $this->payload(['password' => 'short', 'password_confirmation' => 'short']))
            ->assertSessionHasErrors('password');
    }

    public function test_registrations_are_rate_limited(): void
    {
        foreach (range(1, 6) as $attempt) {
            $this->post('/register', [])->assertSessionHasErrors('email');
        }

        $this->post('/register', $this->payload())->assertTooManyRequests();
    }
}
