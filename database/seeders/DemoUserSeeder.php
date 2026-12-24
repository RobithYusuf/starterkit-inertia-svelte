<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Accounts for local development and demos. The password is "password", so this
 * seeder is skipped in production (see config/starterkit.php).
 */
class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            'superadmin@example.com' => ['Super Admin', RoleName::SuperAdmin],
            'admin@example.com' => ['Admin User', RoleName::Admin],
            'member@example.com' => ['Member User', RoleName::Member],
        ];

        foreach ($accounts as $email => [$name, $role]) {
            $user = User::firstOrNew(['email' => $email]);

            if ($user->exists) {
                continue;
            }

            $user->forceFill([
                'name' => $name,
                'password' => 'password',
                'email_verified_at' => now(),
            ])->save();

            $user->assignRole($role);
        }

        if (User::count() > count($accounts)) {
            return;
        }

        User::factory(50)
            ->sequence(fn (): array => [
                'is_active' => fake()->boolean(90),
                'created_at' => fake()->dateTimeBetween('-90 days'),
            ])
            ->create()
            ->each(fn (User $user) => $user->assignRole(RoleName::Member));
    }
}
