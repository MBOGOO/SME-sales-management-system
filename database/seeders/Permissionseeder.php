<?php

namespace Database\Seeders;

use App\Http\Controllers\RolePermissionController;
use App\Models\Permission;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // ── Define all system permissions ──────────────────────
        $permissions = [

            // Dashboard
            ['module' => 'Dashboard',   'name' => 'View Dashboard',          'slug' => 'view_dashboard',          'sort_order' => 1],

            // Sales / POS
            ['module' => 'Sales',       'name' => 'View Sales',               'slug' => 'view_sales',              'sort_order' => 1],
            ['module' => 'Sales',       'name' => 'Create Sale (POS)',         'slug' => 'create_sale',             'sort_order' => 2],
            ['module' => 'Sales',       'name' => 'Refund Sale',               'slug' => 'refund_sale',             'sort_order' => 3],
            ['module' => 'Sales',       'name' => 'Delete Sale',               'slug' => 'delete_sale',             'sort_order' => 4],
            ['module' => 'Sales',       'name' => 'Print/Download Receipt',    'slug' => 'print_receipt',           'sort_order' => 5],

            // Products
            ['module' => 'Products',    'name' => 'View Products',             'slug' => 'view_products',           'sort_order' => 1],
            ['module' => 'Products',    'name' => 'Create Product',            'slug' => 'create_product',          'sort_order' => 2],
            ['module' => 'Products',    'name' => 'Edit Product',              'slug' => 'edit_product',            'sort_order' => 3],
            ['module' => 'Products',    'name' => 'Delete Product',            'slug' => 'delete_product',          'sort_order' => 4],
            ['module' => 'Products',    'name' => 'Adjust Stock',              'slug' => 'adjust_stock',            'sort_order' => 5],
            ['module' => 'Products',    'name' => 'View Stock Movements',      'slug' => 'view_stock_movements',    'sort_order' => 6],

            // Categories
            ['module' => 'Categories',  'name' => 'View Categories',           'slug' => 'view_categories',         'sort_order' => 1],
            ['module' => 'Categories',  'name' => 'Create Category',           'slug' => 'create_category',         'sort_order' => 2],
            ['module' => 'Categories',  'name' => 'Edit Category',             'slug' => 'edit_category',           'sort_order' => 3],
            ['module' => 'Categories',  'name' => 'Delete Category',           'slug' => 'delete_category',         'sort_order' => 4],

            // Suppliers
            ['module' => 'Suppliers',   'name' => 'View Suppliers',            'slug' => 'view_suppliers',          'sort_order' => 1],
            ['module' => 'Suppliers',   'name' => 'Create Supplier',           'slug' => 'create_supplier',         'sort_order' => 2],
            ['module' => 'Suppliers',   'name' => 'Edit Supplier',             'slug' => 'edit_supplier',           'sort_order' => 3],
            ['module' => 'Suppliers',   'name' => 'Delete Supplier',           'slug' => 'delete_supplier',         'sort_order' => 4],

            // Customers
            ['module' => 'Customers',   'name' => 'View Customers',            'slug' => 'view_customers',          'sort_order' => 1],
            ['module' => 'Customers',   'name' => 'Create Customer',           'slug' => 'create_customer',         'sort_order' => 2],
            ['module' => 'Customers',   'name' => 'Edit Customer',             'slug' => 'edit_customer',           'sort_order' => 3],
            ['module' => 'Customers',   'name' => 'Delete Customer',           'slug' => 'delete_customer',         'sort_order' => 4],
            ['module' => 'Customers',   'name' => 'View Purchase History',     'slug' => 'view_customer_history',   'sort_order' => 5],
            ['module' => 'Customers',   'name' => 'Settle Customer Debt',      'slug' => 'settle_customer_debt',    'sort_order' => 6],

            // Expenses
            ['module' => 'Expenses',    'name' => 'View Expenses',             'slug' => 'view_expenses',           'sort_order' => 1],
            ['module' => 'Expenses',    'name' => 'Create Expense',            'slug' => 'create_expense',          'sort_order' => 2],
            ['module' => 'Expenses',    'name' => 'Edit Expense',              'slug' => 'edit_expense',            'sort_order' => 3],
            ['module' => 'Expenses',    'name' => 'Delete Expense',            'slug' => 'delete_expense',          'sort_order' => 4],

            // Reports
            ['module' => 'Reports',     'name' => 'View Reports',              'slug' => 'view_reports',            'sort_order' => 1],
            ['module' => 'Reports',     'name' => 'Daily Sales Report',        'slug' => 'report_daily',            'sort_order' => 2],
            ['module' => 'Reports',     'name' => 'Monthly Sales Report',      'slug' => 'report_monthly',          'sort_order' => 3],
            ['module' => 'Reports',     'name' => 'Profit & Loss Report',      'slug' => 'report_profit_loss',      'sort_order' => 4],
            ['module' => 'Reports',     'name' => 'Top Products Report',       'slug' => 'report_top_products',     'sort_order' => 5],
            ['module' => 'Reports',     'name' => 'Export Reports (PDF/Excel)', 'slug' => 'export_reports',         'sort_order' => 6],

            // Users
            ['module' => 'Users',       'name' => 'View Users',                'slug' => 'view_users',              'sort_order' => 1],
            ['module' => 'Users',       'name' => 'Create User',               'slug' => 'create_user',             'sort_order' => 2],
            ['module' => 'Users',       'name' => 'Edit User',                 'slug' => 'edit_user',               'sort_order' => 3],
            ['module' => 'Users',       'name' => 'Delete User',               'slug' => 'delete_user',             'sort_order' => 4],
            ['module' => 'Users',       'name' => 'Manage Roles & Permissions', 'slug' => 'manage_permissions',      'sort_order' => 5],

            // Audit
            ['module' => 'Audit',       'name' => 'View Audit Logs',           'slug' => 'view_audit_logs',         'sort_order' => 1],
        ];

        foreach ($permissions as $perm) {
            Permission::updateOrCreate(['slug' => $perm['slug']], $perm);
        }

        $this->command->info('✅ Permissions seeded: '.count($permissions));

        // ── Seed default role assignments ──────────────────────
        $defaults = RolePermissionController::defaultPermissions();

        foreach ($defaults as $role => $slugs) {
            if ($role === 'admin') {
                // Admin gets ALL
                $ids = Permission::pluck('id')->toArray();
            } else {
                $ids = Permission::whereIn('slug', $slugs)->pluck('id')->toArray();
            }
            RolePermission::syncForRole($role, $ids);
            $this->command->info("  → {$role}: ".count($ids).' permissions assigned');
        }

        // ── Seed default admin user ────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@sms.local'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '+254700000000',
                'is_active' => true,
            ]
        );

        // ── Seed sample users per role ─────────────────────────
        $sampleUsers = [
            ['name' => 'Jane Manager',   'email' => 'manager@sms.local',   'role' => 'manager'],
            ['name' => 'John Cashier',   'email' => 'cashier@sms.local',   'role' => 'cashier'],
            ['name' => 'Mary Inventory', 'email' => 'inventory@sms.local', 'role' => 'inventory_staff'],
        ];

        foreach ($sampleUsers as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                array_merge($u, ['password' => Hash::make('password123'), 'is_active' => true])
            );
        }

        $this->command->info('✅ Sample users seeded.');
    }
}
