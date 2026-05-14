<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerGroupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PricelistController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductDiscountController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ── Public routes ──────────────────────────────────────────────
Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Authenticated routes ────────────────────────────────────────
Route::middleware(['auth', 'role:admin,manager,cashier,inventory_staff'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── POS / Sales ─────────────────────────────────────────────
    Route::middleware('role:admin,manager,cashier')->group(function () {
        Route::get('/pos', [SalesController::class, 'pos'])->name('pos');
        Route::post('/cart/add', [SalesController::class, 'addToCart'])->name('cart.add');
        Route::post('/cart/update', [SalesController::class, 'updateCart'])->name('cart.update');
        Route::post('/cart/remove', [SalesController::class, 'removeFromCart'])->name('cart.remove');
        Route::post('/cart/clear', [SalesController::class, 'clearCart'])->name('cart.clear');
        Route::post('/checkout', [SalesController::class, 'checkout'])->name('checkout');
        Route::get('/sales/receipt/{sale}', [SalesController::class, 'receipt'])->name('sales.receipt');
        Route::get('/sales/receipt-pdf/{sale}', [SalesController::class, 'receiptPdf'])->name('sales.receipt.pdf');
    });

    Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
    Route::get('/sales/{sale}', [SalesController::class, 'show'])->name('sales.show');

    Route::post('/sales/{sale}/refund', [SalesController::class, 'refund'])
        ->name('sales.refund')
        ->middleware('role:admin,manager');

    Route::middleware(['auth'])->group(function () {
        Route::resource('pricelists', PricelistController::class);
    });

    Route::middleware(['auth'])->group(function () {
        Route::resource('customer-groups', CustomerGroupController::class);
    });

    Route::middleware(['auth'])->group(function () {
        Route::resource('product-discounts', ProductDiscountController::class);
    });

    // ── Products ───────────────────────────────────────────────
    Route::resource('products', ProductController::class);

    Route::post('/products/{product}/adjust-stock', [ProductController::class, 'adjustStock'])
        ->name('products.adjust-stock')
        ->middleware('role:admin,manager,inventory_staff');

    Route::middleware(['auth'])->group(function () {
        Route::resource('offers', OfferController::class);
    });

    // ── Categories ──────────────────────────────────────────────
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // ── Suppliers ───────────────────────────────────────────────
    Route::resource('suppliers', SupplierController::class)->except(['show']);

    // ── Customers ───────────────────────────────────────────────
    Route::resource('customers', CustomerController::class);

    Route::post('/customers/{customer}/settle-debt', [CustomerController::class, 'settleDebt'])
        ->name('customers.settle-debt');

    // ── Expenses ────────────────────────────────────────────────
    Route::resource('expenses', ExpenseController::class)->except(['show']);

    // ── Reports ────────────────────────────────────────────────
    Route::middleware('role:admin,manager')
        ->prefix('reports')
        ->name('reports.')
        ->group(function () {

            Route::get('/daily', [ReportController::class, 'daily'])->name('daily');
            Route::get('/monthly', [ReportController::class, 'monthly'])->name('monthly');
            Route::get('/profit-loss', [ReportController::class, 'profitLoss'])->name('profit-loss');
            Route::get('/top-products', [ReportController::class, 'topProducts'])->name('top-products');
            Route::get('/export-pdf/{type}', [ReportController::class, 'exportPdf'])->name('export-pdf');
            Route::get('/export-excel', [ReportController::class, 'exportExcel'])->name('export-excel');
        });

    Route::middleware(['auth'])->group(function () {
        Route::get('/settings', [SystemSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SystemSettingController::class, 'update'])->name('settings.update');
    });

    // ── Roles & Permissions ─────────────────────────────────────
    Route::middleware(['auth', 'role:admin'])
        ->prefix('roles')
        ->name('roles.')
        ->group(function () {

            Route::get('/', [RolePermissionController::class, 'index'])->name('index');
            Route::post('/save-matrix', [RolePermissionController::class, 'saveMatrix'])->name('save');
            Route::post('/toggle', [RolePermissionController::class, 'togglePermission'])->name('toggle');
            Route::post('/copy', [RolePermissionController::class, 'copyFrom'])->name('copy');
            Route::post('/reset', [RolePermissionController::class, 'resetRole'])->name('reset');

            // ADD PERMISSION
            Route::post('/add-permission', [RolePermissionController::class, 'addPermission'])
                ->name('add-permission');
        });

    // ── USERS (FIXED HERE) ──────────────────────────────────────
    Route::middleware('role:admin')->group(function () {

        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'register'])->name('register.post');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');

        // ✅ FIX ADDED (THIS WAS MISSING)
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/audit-logs', [UserController::class, 'auditLogs'])->name('audit.logs');
    });

});
