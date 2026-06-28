<?php

namespace Database\Seeders;

use App\Enums\PermissionEnum;
use App\Enums\RoleEnum;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Clear cached permissions so fresh assignments take effect
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create all canonical permissions (idempotent — safe to re-run)
        foreach (PermissionEnum::cases() as $permission) {
            Permission::firstOrCreate([
                'name' => $permission->value,
                'guard_name' => 'web',
            ]);
        }

        // Create the three tiers of roles
        $admin = Role::firstOrCreate(['name' => RoleEnum::Admin->value, 'guard_name' => 'web']);
        $manager = Role::firstOrCreate(['name' => RoleEnum::Manager->value, 'guard_name' => 'web']);
        $user = Role::firstOrCreate(['name' => RoleEnum::User->value, 'guard_name' => 'web']);

        // syncPermissions is idempotent: removes old, adds new — safe to re-run
        $admin->syncPermissions(PermissionEnum::adminPermissions());
        $manager->syncPermissions(PermissionEnum::managerPermissions());
        $user->syncPermissions(PermissionEnum::userPermissions());

        $this->command->info('✓ Roles and permissions seeded.');
    }
}
