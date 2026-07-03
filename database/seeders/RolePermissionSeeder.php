<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // admin
            'manage users',
            'manage properties',
            'manage property types',
            'manage cities',
            'manage settings',
            'view statistics',
            'manage messages',
            // owner
            'create properties',
            'edit own properties',
            'delete own properties',
            'manage property gallery',
            'view own contacts',
            // user
            'add favorites',
            'contact owners',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        $owner = Role::firstOrCreate(['name' => 'owner']);
        $owner->syncPermissions([
            'create properties',
            'edit own properties',
            'delete own properties',
            'manage property gallery',
            'view own contacts',
            'add favorites',
            'contact owners',
        ]);

        $user = Role::firstOrCreate(['name' => 'user']);
        $user->syncPermissions([
            'add favorites',
            'contact owners',
        ]);
    }
}
