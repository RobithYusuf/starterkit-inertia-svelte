<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SessionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['session.driver' => 'database']);
    }

    private function createSession(User $user, string $id): void
    {
        DB::table('sessions')->insert([
            'id' => $id,
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0) Firefox/132.0',
            'payload' => '',
            'last_activity' => time(),
        ]);
    }

    private function publicId(string $id): string
    {
        return hash_hmac('sha256', $id, config('app.key'));
    }

    public function test_real_session_ids_are_never_exposed(): void
    {
        $user = $this->userWithRole(RoleName::Member);
        $this->createSession($user, 'secret-session-id');

        $this->actingAs($user)->get('/sessions')
            ->assertDontSee('secret-session-id')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard/Sessions')
                ->has('sessions', 1)
                ->where('sessions.0.id', $this->publicId('secret-session-id'))
                ->where('sessions.0.device.browser', 'Firefox'));
    }

    public function test_a_session_can_only_be_revoked_with_the_password(): void
    {
        $user = $this->userWithRole(RoleName::Member);
        $this->createSession($user, 'other-device');
        $this->actingAs($user);
        $url = '/sessions/'.$this->publicId('other-device');

        $this->delete($url, ['password' => 'wrong'])->assertSessionHasErrors('password');
        $this->assertDatabaseHas('sessions', ['id' => 'other-device']);

        $token = $user->fresh()->remember_token;
        $this->delete($url, ['password' => 'password'])->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('sessions', ['id' => 'other-device']);
        $this->assertNotSame($token, $user->fresh()->remember_token);
    }

    public function test_sessions_of_other_users_cannot_be_revoked(): void
    {
        $user = $this->userWithRole(RoleName::Member);
        $this->createSession(User::factory()->create(), 'not-mine');

        $this->actingAs($user)->delete('/sessions/'.$this->publicId('not-mine'), ['password' => 'password'])->assertNotFound();
        $this->delete('/sessions', ['password' => 'password']);

        $this->assertDatabaseHas('sessions', ['id' => 'not-mine']);
    }
}
