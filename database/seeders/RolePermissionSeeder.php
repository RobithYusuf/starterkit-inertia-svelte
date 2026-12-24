<?php

namespace Database\Seeders;

use App\Enums\PermissionName;
use App\Enums\RoleName;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Safe to run on every deployment: it only adds what is missing and keeps the
 * changes made from the admin panel.
 */
class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $created = collect(PermissionName::cases())
            ->filter(fn (PermissionName $permission): bool => Permission::firstOrCreate([
                'name' => $permission->value,
                'guard_name' => 'web',
            ])->wasRecentlyCreated);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (RoleName::cases() as $case) {
            $role = Role::firstOrCreate(['name' => $case->value, 'guard_name' => 'web']);
            $defaults = collect($case->defaultPermissions());

            // An existing role only receives the permissions that are new.
            $role->givePermissionTo(
                $defaults
                    ->filter(fn (PermissionName $permission): bool => $role->wasRecentlyCreated || $created->contains($permission))
                    ->all(),
            );
        }
    }
}
