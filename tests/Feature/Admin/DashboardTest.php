<?php

namespace Tests\Feature\Admin;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_shows_real_statistics(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Admin));
        User::factory(2)->withRole(RoleName::Member)->create();
        User::factory()->withRole(RoleName::Member)->inactive()->create(['created_at' => now()->subDays(3)]);

        $this->get('/admin/dashboard')->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard/Admin/Index')
            ->where('stats.total_users', 4)
            ->where('stats.active_users', 3)
            ->where('roleDistribution.0', ['name' => 'member', 'count' => 3])
            ->has('registrations', 7)
            ->where('registrations.6', ['date' => today()->toDateString(), 'count' => 3])
            ->where('registrations.3.count', 1)
            ->has('recentUsers', 4));
    }

    public function test_the_period_can_be_changed(): void
    {
        $this->actingAs($this->userWithRole(RoleName::Admin));

        $this->get('/admin/dashboard?days=30')->assertInertia(fn (Assert $page) => $page->has('registrations', 30));
        $this->get('/admin/dashboard?days=9999')->assertInertia(fn (Assert $page) => $page->has('registrations', 7));
    }
}
