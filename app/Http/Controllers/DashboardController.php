<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $thisYear = Carbon::now()->startOfYear();

        // ── Today ──────────────────────────────────────────────
        $todaySales = Sale::whereDate('created_at', $today)->where('status', 'completed')->sum('total_amount');
        $todayOrders = Sale::whereDate('created_at', $today)->where('status', 'completed')->count();
        $todayProfit = Sale::with('items')->whereDate('created_at', $today)
            ->where('status', 'completed')->get()
            ->sum(fn ($s) => $s->profit);

        // ── This Month ─────────────────────────────────────────
        $monthSales = Sale::where('created_at', '>=', $thisMonth)->where('status', 'completed')->sum('total_amount');
        $monthExpenses = Expense::where('expense_date', '>=', $thisMonth)->sum('amount');

        // ── Stock ──────────────────────────────────────────────
        $totalProducts = Product::where('is_active', true)->count();
        $lowStockProducts = Product::where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')->get();
        $outOfStock = Product::where('stock_quantity', '<=', 0)->count();

        // ── Customers ──────────────────────────────────────────
        $totalCustomers = Customer::where('is_active', true)->count();
        $debtCustomers = Customer::where('current_balance', '>', 0)->count();

        // ── Monthly sales chart (last 12 months) ───────────────
        $chartData = Sale::where('status', 'completed')
            ->where('created_at', '>=', Carbon::now()->subMonths(11)->startOfMonth())
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(total_amount) as total'),
                DB::raw('COUNT(*) as orders')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // ── Top 5 selling products this month ─────────────────
        $topProducts = SaleItem::with('product')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.created_at', '>=', $thisMonth)
            ->where('sales.status', 'completed')
            ->select('product_id', DB::raw('SUM(quantity) as qty_sold'), DB::raw('SUM(total) as revenue'))
            ->groupBy('product_id')
            ->orderByDesc('qty_sold')
            ->limit(5)
            ->get();

        // ── Recent sales ───────────────────────────────────────
        $recentSales = Sale::with(['customer', 'user'])
            ->latest()->limit(8)->get();

        return view('dashboard', compact(
            'todaySales', 'todayOrders', 'todayProfit',
            'monthSales', 'monthExpenses',
            'totalProducts', 'lowStockProducts', 'outOfStock',
            'totalCustomers', 'debtCustomers',
            'chartData', 'topProducts', 'recentSales'
        ));
    }
}
