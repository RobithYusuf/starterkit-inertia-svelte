<?php

namespace Tests;

use App\Enums\RoleName;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * Create a user with one of the seeded roles.
     *
     * @param  array<string, mixed>  $attributes
     */
    protected function userWithRole(RoleName|string $role, array $attributes = []): User
    {
        $this->seed(RolePermissionSeeder::class);

        return User::factory()->withRole($role)->create($attributes)->fresh();
    }
}
