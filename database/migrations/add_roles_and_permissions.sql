-- Add roles
INSERT INTO roles (name, display_name, description, created_at, updated_at)
VALUES 
('admin', 'Administrator', 'Full access to all system features', NOW(), NOW()),
('manager', 'Manager', 'Manages day-to-day operations and staff', NOW(), NOW()),
('supervisor', 'Supervisor', 'Oversees operations and staff', NOW(), NOW()),
('sales_rep', 'Sales Representative', 'Handles sales and customer interactions', NOW(), NOW()),
('cashier', 'Cashier', 'Processes payments and transactions', NOW(), NOW()),
('accountant', 'Accountant', 'Manages financial records and reporting', NOW(), NOW())
ON DUPLICATE KEY UPDATE 
display_name = VALUES(display_name),
description = VALUES(description),
updated_at = NOW();

-- Add permissions
INSERT INTO permissions (name, display_name, description, created_at, updated_at)
VALUES 
-- Dashboard permissions
('view_dashboard', 'View Dashboard', 'Can view the dashboard', NOW(), NOW()),

-- Sales permissions
('create_sale', 'Create Sale', 'Can create new sales', NOW(), NOW()),
('view_sales', 'View Sales', 'Can view sales records', NOW(), NOW()),
('edit_sale', 'Edit Sale', 'Can edit existing sales', NOW(), NOW()),
('delete_sale', 'Delete Sale', 'Can delete sales', NOW(), NOW()),

-- Product permissions
('create_product', 'Create Product', 'Can create new products', NOW(), NOW()),
('view_products', 'View Products', 'Can view product listings', NOW(), NOW()),
('edit_product', 'Edit Product', 'Can edit existing products', NOW(), NOW()),
('delete_product', 'Delete Product', 'Can delete products', NOW(), NOW()),

-- Customer permissions
('create_customer', 'Create Customer', 'Can create new customers', NOW(), NOW()),
('view_customers', 'View Customers', 'Can view customer listings', NOW(), NOW()),
('edit_customer', 'Edit Customer', 'Can edit existing customers', NOW(), NOW()),
('delete_customer', 'Delete Customer', 'Can delete customers', NOW(), NOW()),

-- Report permissions
('view_reports', 'View Reports', 'Can view reports', NOW(), NOW()),
('generate_reports', 'Generate Reports', 'Can generate new reports', NOW(), NOW()),

-- User management permissions
('create_user', 'Create User', 'Can create new users', NOW(), NOW()),
('view_users', 'View Users', 'Can view user listings', NOW(), NOW()),
('edit_user', 'Edit User', 'Can edit existing users', NOW(), NOW()),
('delete_user', 'Delete User', 'Can delete users', NOW(), NOW()),

-- Settings permissions
('manage_settings', 'Manage Settings', 'Can manage system settings', NOW(), NOW()),

-- Role and permission management
('manage_roles', 'Manage Roles', 'Can manage roles and permissions', NOW(), NOW())
ON DUPLICATE KEY UPDATE 
display_name = VALUES(display_name),
description = VALUES(description),
updated_at = NOW();

-- Assign all permissions to admin role
INSERT INTO permission_role (permission_id, role_id)
SELECT p.id, r.id
FROM permissions p, roles r
WHERE r.name = 'admin'
ON DUPLICATE KEY UPDATE permission_id = VALUES(permission_id);

-- Assign permissions to manager role
INSERT INTO permission_role (permission_id, role_id)
SELECT p.id, r.id
FROM permissions p, roles r
WHERE r.name = 'manager'
AND p.name IN (
    'view_dashboard', 'create_sale', 'view_sales', 'edit_sale',
    'create_product', 'view_products', 'edit_product',
    'create_customer', 'view_customers', 'edit_customer',
    'view_reports', 'generate_reports',
    'create_user', 'view_users', 'edit_user'
)
ON DUPLICATE KEY UPDATE permission_id = VALUES(permission_id);

-- Assign permissions to supervisor role
INSERT INTO permission_role (permission_id, role_id)
SELECT p.id, r.id
FROM permissions p, roles r
WHERE r.name = 'supervisor'
AND p.name IN (
    'view_dashboard', 'create_sale', 'view_sales', 'edit_sale',
    'view_products', 'edit_product',
    'create_customer', 'view_customers', 'edit_customer',
    'view_reports'
)
ON DUPLICATE KEY UPDATE permission_id = VALUES(permission_id);

-- Assign permissions to sales_rep role
INSERT INTO permission_role (permission_id, role_id)
SELECT p.id, r.id
FROM permissions p, roles r
WHERE r.name = 'sales_rep'
AND p.name IN (
    'view_dashboard', 'create_sale', 'view_sales',
    'view_products',
    'create_customer', 'view_customers'
)
ON DUPLICATE KEY UPDATE permission_id = VALUES(permission_id);

-- Assign permissions to cashier role
INSERT INTO permission_role (permission_id, role_id)
SELECT p.id, r.id
FROM permissions p, roles r
WHERE r.name = 'cashier'
AND p.name IN (
    'view_dashboard', 'create_sale', 'view_sales',
    'view_products',
    'view_customers'
)
ON DUPLICATE KEY UPDATE permission_id = VALUES(permission_id);

-- Assign permissions to accountant role
INSERT INTO permission_role (permission_id, role_id)
SELECT p.id, r.id
FROM permissions p, roles r
WHERE r.name = 'accountant'
AND p.name IN (
    'view_dashboard', 'view_sales',
    'view_products',
    'view_customers',
    'view_reports', 'generate_reports'
)
ON DUPLICATE KEY UPDATE permission_id = VALUES(permission_id);