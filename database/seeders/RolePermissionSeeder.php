<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view dashboard',

            'view users',
            'create users',
            'edit users',
            'delete users',

            'view roles',
            'create roles',
            'edit roles',
            'delete roles',

            'view permissions',
            'assign permissions',

            'view todos',
            'create todos',
            'edit todos',
            'delete todos',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $admin = Role::firstOrCreate([
            'name' => 'Admin',
            'guard_name' => 'web',
        ]);

        $manager = Role::firstOrCreate([
            'name' => 'Manager',
            'guard_name' => 'web',
        ]);

        $user = Role::firstOrCreate([
            'name' => 'User',
            'guard_name' => 'web',
        ]);

        $admin->syncPermissions($permissions);

        $manager->syncPermissions([
            'view dashboard',
            'view users',
            'view todos',
            'create todos',
            'edit todos',
        ]);

        $user->syncPermissions([
            'view dashboard',
            'view todos',
            'create todos',
            'edit todos',
            'delete todos',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}