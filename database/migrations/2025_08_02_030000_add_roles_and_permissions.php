<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

class AddRolesAndPermissions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Create roles if they don't exist
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Full access to all system features'
            ],
            [
                'name' => 'manager',
                'display_name' => 'Manager',
                'description' => 'Manages day-to-day operations and staff'
            ],
            [
                'name' => 'supervisor',
                'display_name' => 'Supervisor',
                'description' => 'Oversees operations and staff'
            ],
            [
                'name' => 'sales_rep',
                'display_name' => 'Sales Representative',
                'description' => 'Handles sales and customer interactions'
            ],
            [
                'name' => 'cashier',
                'display_name' => 'Cashier',
                'description' => 'Processes payments and transactions'
            ],
            [
                'name' => 'accountant',
                'display_name' => 'Accountant',
                'description' => 'Manages financial records and reporting'
            ]
        ];

        foreach ($roles as $role) {
            $existingRole = Role::where('name', $role['name'])->first();
            if (!$existingRole) {
                Role::create($role);
            }
        }

        // Create permissions if they don't exist
        $permissions = [
            // Dashboard permissions
            [
                'name' => 'view_dashboard',
                'display_name' => 'View Dashboard',
                'description' => 'Can view the dashboard'
            ],
            
            // Sales permissions
            [
                'name' => 'create_sale',
                'display_name' => 'Create Sale',
                'description' => 'Can create new sales'
            ],
            [
                'name' => 'view_sales',
                'display_name' => 'View Sales',
                'description' => 'Can view sales records'
            ],
            [
                'name' => 'edit_sale',
                'display_name' => 'Edit Sale',
                'description' => 'Can edit existing sales'
            ],
            [
                'name' => 'delete_sale',
                'display_name' => 'Delete Sale',
                'description' => 'Can delete sales'
            ],
            
            // Product permissions
            [
                'name' => 'create_product',
                'display_name' => 'Create Product',
                'description' => 'Can create new products'
            ],
            [
                'name' => 'view_products',
                'display_name' => 'View Products',
                'description' => 'Can view product listings'
            ],
            [
                'name' => 'edit_product',
                'display_name' => 'Edit Product',
                'description' => 'Can edit existing products'
            ],
            [
                'name' => 'delete_product',
                'display_name' => 'Delete Product',
                'description' => 'Can delete products'
            ],
            
            // Customer permissions
            [
                'name' => 'create_customer',
                'display_name' => 'Create Customer',
                'description' => 'Can create new customers'
            ],
            [
                'name' => 'view_customers',
                'display_name' => 'View Customers',
                'description' => 'Can view customer listings'
            ],
            [
                'name' => 'edit_customer',
                'display_name' => 'Edit Customer',
                'description' => 'Can edit existing customers'
            ],
            [
                'name' => 'delete_customer',
                'display_name' => 'Delete Customer',
                'description' => 'Can delete customers'
            ],
            
            // Report permissions
            [
                'name' => 'view_reports',
                'display_name' => 'View Reports',
                'description' => 'Can view reports'
            ],
            [
                'name' => 'generate_reports',
                'display_name' => 'Generate Reports',
                'description' => 'Can generate new reports'
            ],
            
            // User management permissions
            [
                'name' => 'create_user',
                'display_name' => 'Create User',
                'description' => 'Can create new users'
            ],
            [
                'name' => 'view_users',
                'display_name' => 'View Users',
                'description' => 'Can view user listings'
            ],
            [
                'name' => 'edit_user',
                'display_name' => 'Edit User',
                'description' => 'Can edit existing users'
            ],
            [
                'name' => 'delete_user',
                'display_name' => 'Delete User',
                'description' => 'Can delete users'
            ],
            
            // Settings permissions
            [
                'name' => 'manage_settings',
                'display_name' => 'Manage Settings',
                'description' => 'Can manage system settings'
            ],
            
            // Role and permission management
            [
                'name' => 'manage_roles',
                'display_name' => 'Manage Roles',
                'description' => 'Can manage roles and permissions'
            ]
        ];

        foreach ($permissions as $permission) {
            $existingPermission = Permission::where('name', $permission['name'])->first();
            if (!$existingPermission) {
                Permission::create($permission);
            }
        }

        // Assign permissions to roles
        $this->assignPermissionsToRoles();
    }

    /**
     * Assign permissions to roles
     */
    private function assignPermissionsToRoles()
    {
        // Get roles
        $adminRole = Role::where('name', 'admin')->first();
        $managerRole = Role::where('name', 'manager')->first();
        $supervisorRole = Role::where('name', 'supervisor')->first();
        $salesRepRole = Role::where('name', 'sales_rep')->first();
        $cashierRole = Role::where('name', 'cashier')->first();
        $accountantRole = Role::where('name', 'accountant')->first();

        // Get all permissions
        $allPermissions = Permission::all()->pluck('id')->toArray();
        
        // Admin gets all permissions
        if ($adminRole) {
            $adminRole->syncPermissions($allPermissions);
        }

        // Manager permissions
        if ($managerRole) {
            $managerPermissions = Permission::whereIn('name', [
                'view_dashboard', 'create_sale', 'view_sales', 'edit_sale',
                'create_product', 'view_products', 'edit_product',
                'create_customer', 'view_customers', 'edit_customer',
                'view_reports', 'generate_reports',
                'create_user', 'view_users', 'edit_user'
            ])->pluck('id')->toArray();
            
            $managerRole->syncPermissions($managerPermissions);
        }

        // Supervisor permissions
        if ($supervisorRole) {
            $supervisorPermissions = Permission::whereIn('name', [
                'view_dashboard', 'create_sale', 'view_sales', 'edit_sale',
                'view_products', 'edit_product',
                'create_customer', 'view_customers', 'edit_customer',
                'view_reports'
            ])->pluck('id')->toArray();
            
            $supervisorRole->syncPermissions($supervisorPermissions);
        }

        // Sales Rep permissions
        if ($salesRepRole) {
            $salesRepPermissions = Permission::whereIn('name', [
                'view_dashboard', 'create_sale', 'view_sales',
                'view_products',
                'create_customer', 'view_customers'
            ])->pluck('id')->toArray();
            
            $salesRepRole->syncPermissions($salesRepPermissions);
        }

        // Cashier permissions
        if ($cashierRole) {
            $cashierPermissions = Permission::whereIn('name', [
                'view_dashboard', 'create_sale', 'view_sales',
                'view_products',
                'view_customers'
            ])->pluck('id')->toArray();
            
            $cashierRole->syncPermissions($cashierPermissions);
        }

        // Accountant permissions
        if ($accountantRole) {
            $accountantPermissions = Permission::whereIn('name', [
                'view_dashboard', 'view_sales',
                'view_products',
                'view_customers',
                'view_reports', 'generate_reports'
            ])->pluck('id')->toArray();
            
            $accountantRole->syncPermissions($accountantPermissions);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Remove the added roles
        $rolesToRemove = ['admin', 'manager', 'supervisor', 'sales_rep', 'cashier', 'accountant'];
        Role::whereIn('name', $rolesToRemove)->delete();

        // Remove the added permissions
        $permissionsToRemove = [
            'view_dashboard', 
            'create_sale', 'view_sales', 'edit_sale', 'delete_sale',
            'create_product', 'view_products', 'edit_product', 'delete_product',
            'create_customer', 'view_customers', 'edit_customer', 'delete_customer',
            'view_reports', 'generate_reports',
            'create_user', 'view_users', 'edit_user', 'delete_user',
            'manage_settings', 'manage_roles'
        ];
        Permission::whereIn('name', $permissionsToRemove)->delete();
    }
}