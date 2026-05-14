<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\RolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RolePermissionController extends Controller
{
    public const ROLES = [
        'admin' => 'Admin',
        'manager' => 'Manager',
        'cashier' => 'Cashier',
        'inventory_staff' => 'Inventory Staff',
    ];

    // ─────────────────────────────────────────────
    // DEFAULT PERMISSIONS FOR EACH ROLE
    // ─────────────────────────────────────────────
    public static function defaultPermissions()
    {
        return [
            'admin' => '*', // Admin gets all permissions
            'manager' => [
                'view_dashboard',
                'view_sales', 'create_sale', 'refund_sale', 'print_receipt',
                'view_products', 'create_product', 'edit_product', 'adjust_stock', 'view_stock_movements',
                'view_categories', 'create_category', 'edit_category',
                'view_suppliers', 'create_supplier', 'edit_supplier',
                'view_customers', 'create_customer', 'edit_customer', 'view_customer_history', 'settle_customer_debt',
                'view_expenses', 'create_expense', 'edit_expense',
                'view_reports', 'report_daily', 'report_monthly', 'report_profit_loss', 'report_top_products', 'export_reports',
                'view_audit_logs',
            ],
            'cashier' => [
                'view_dashboard',
                'view_sales', 'create_sale', 'print_receipt',
                'view_products',
                'view_categories',
                'view_customers', 'create_customer',
                'view_expenses', 'create_expense',
                'view_reports',
            ],
            'inventory_staff' => [
                'view_dashboard',
                'view_products', 'create_product', 'edit_product', 'adjust_stock', 'view_stock_movements',
                'view_categories', 'create_category', 'edit_category',
                'view_suppliers', 'create_supplier', 'edit_supplier',
            ],
        ];
    }

    // ─────────────────────────────────────────────
    // MATRIX VIEW (FIXED MODULE HANDLING)
    // ─────────────────────────────────────────────
    public function index()
    {
        // 🔥 FIX: ensure module is never null
        $permissions = Permission::orderBy('module')
            ->orderBy('sort_order')
            ->get()
            ->map(function ($p) {
                $p->module = $p->module ?: 'General';

                return $p;
            });

        $grouped = $permissions->groupBy('module');
        $roles = self::ROLES;
        $assigned = [];

        foreach (array_keys($roles) as $role) {
            $assigned[$role] = RolePermission::where('role', $role)
                ->pluck('permission_id')
                ->toArray();
        }

        // 🔥 FIX: clean modules list for dropdown
        $modules = Permission::select('module')
            ->whereNotNull('module')
            ->where('module', '!=', '')
            ->distinct()
            ->orderBy('module')
            ->pluck('module');

        return view('roles.index', compact(
            'grouped',
            'roles',
            'assigned',
            'permissions',
            'modules'
        ));
    }

    // ─────────────────────────────────────────────
    // TOGGLE PERMISSION
    // ─────────────────────────────────────────────
    public function togglePermission(Request $request)
    {
        $request->validate([
            'role' => 'required|in:admin,manager,cashier,inventory_staff',
            'permission_id' => 'required|exists:permissions,id',
            'granted' => 'required|boolean',
        ]);

        if ($request->role === 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Admin always has all permissions',
            ]);
        }

        if ($request->granted) {
            RolePermission::firstOrCreate([
                'role' => $request->role,
                'permission_id' => $request->permission_id,
            ]);
        } else {
            RolePermission::where('role', $request->role)
                ->where('permission_id', $request->permission_id)
                ->delete();
        }

        return response()->json(['success' => true]);
    }

    // ─────────────────────────────────────────────
    // ADD PERMISSION (FIXED MODULE HANDLING)
    // ─────────────────────────────────────────────
    public function addPermission(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:permissions,slug',
            'module' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        // 🔥 FORCE CLEAN MODULE
        $module = trim($data['module']);

        if ($module === '') {
            return response()->json([
                'success' => false,
                'message' => 'Module is required',
            ], 422);
        }

        $permission = Permission::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['slug'], '_'),
            'module' => $module,
            'description' => $data['description'] ?? null,
            'sort_order' => 99,
        ]);

        // auto assign admin
        RolePermission::firstOrCreate([
            'role' => 'admin',
            'permission_id' => $permission->id,
        ]);

        return response()->json([
            'success' => true,
            'permission' => $permission,
        ]);
    }

    // ─────────────────────────────────────────────
    // COPY ROLE
    // ─────────────────────────────────────────────
    public function copyFrom(Request $request)
    {
        $request->validate([
            'from_role' => 'required',
            'to_role' => 'required|different:from_role',
        ]);

        RolePermission::where('role', $request->to_role)->delete();

        $ids = RolePermission::where('role', $request->from_role)
            ->pluck('permission_id')
            ->toArray();

        foreach ($ids as $id) {
            RolePermission::create([
                'role' => $request->to_role,
                'permission_id' => $id,
            ]);
        }

        return back()->with('success', 'Copied successfully');
    }

    // ─────────────────────────────────────────────
    // RESET ROLE
    // ─────────────────────────────────────────────
    public function resetRole(Request $request)
    {
        $request->validate([
            'role' => 'required',
        ]);

        RolePermission::where('role', $request->role)->delete();

        return back()->with('success', 'Role reset');
    }

    // ─────────────────────────────────────────────
    // MODULES API (OPTIONAL BUT USEFUL)
    // ─────────────────────────────────────────────
    public function modules()
    {
        return response()->json(
            Permission::whereNotNull('module')
                ->where('module', '!=', '')
                ->distinct()
                ->pluck('module')
        );
    }
}
