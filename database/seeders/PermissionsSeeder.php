<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Define permissions
        $permissions = [
            'manage users',
            'manage posts',
            'manage system',
        ];

        // Create permissions if not exists
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web']
            );
        }

        // Create roles
        $adminRole = Role::firstOrCreate(
            ['name_ar' => 'admin', 'guard_name' => 'web']
        );

        $userRole = Role::firstOrCreate(
            ['name_ar' => 'user', 'guard_name' => 'web']
        );

        // Assign all permissions to admin
        $adminRole->syncPermissions(Permission::all());

        // Assign limited permissions to user
        $userRole->syncPermissions([
            'manage posts',
        ]);

        // Assign admin role to first user
        $adminUser = User::first();
        if ($adminUser) {
            $adminUser->assignRole('Admin');
        }
    }
}
