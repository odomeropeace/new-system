<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'create-users',
            'read-users',
            'update-users',
            'delete-users',
            'create-products',
            'read-products',
            'update-products',
            'delete-products',
            'create-categories',
            'read-categories',
            'update-categories',
            'delete-categories',
            'create-sales',
            'read-sales',
            'update-sales',
            'delete-sales',
            'create-customers',
            'read-customers',
            'update-customers',
            'delete-customers',
            'create-suppliers',
            'read-suppliers',
            'update-suppliers',
            'delete-suppliers',
            'create-expenses',
            'read-expenses',
            'update-expenses',
            'delete-expenses',
            'read-reports',
            'manage-settings',
        ];

        foreach ($permissions as $permission) {
            $existingPermission = Permission::where('name', $permission)->first();
            if (!$existingPermission) {
                Permission::create([
                    'name' => $permission,
                    'display_name' => ucwords(str_replace('-', ' ', $permission)),
                    'guard_name' => 'web'
                ]);
            }
        }

        // Create roles and assign permissions
        $role = Role::where('name', 'admin')->first();
        if (!$role) {
            $role = Role::create([
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Administrator with full access',
                'guard_name' => 'web'
            ]);
        }
        $role->givePermissionTo(Permission::all());

        $role = Role::where('name', 'manager')->first();
        if (!$role) {
            $role = Role::create([
                'name' => 'manager',
                'display_name' => 'Manager',
                'description' => 'Manager with limited access',
                'guard_name' => 'web'
            ]);
        }
        $role->givePermissionTo([
            'read-users',
            'create-products',
            'read-products',
            'update-products',
            'delete-products',
            'create-categories',
            'read-categories',
            'update-categories',
            'delete-categories',
            'create-sales',
            'read-sales',
            'update-sales',
            'delete-sales',
            'create-customers',
            'read-customers',
            'update-customers',
            'delete-customers',
            'create-suppliers',
            'read-suppliers',
            'update-suppliers',
            'delete-suppliers',
            'create-expenses',
            'read-expenses',
            'update-expenses',
            'delete-expenses',
            'read-reports',
        ]);

        $role = Role::where('name', 'cashier')->first();
        if (!$role) {
            $role = Role::create([
                'name' => 'cashier',
                'display_name' => 'Cashier',
                'description' => 'Cashier with limited access',
                'guard_name' => 'web'
            ]);
        }
        $role->givePermissionTo([
            'read-products',
            'read-categories',
            'create-sales',
            'read-sales',
            'read-customers',
        ]);

        // Create admin user
        $user = User::where('email', 'admin@example.com')->first();
        if (!$user) {
            $user = User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'role_id' => 1,
            ]);
        }
        $user->assignRole('admin');
    }
}