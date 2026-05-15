<?php

namespace App\Http\Controllers;

use App\Exports\SalesReportExport;
use App\Models\Expense;
use App\Models\Sale;
use App\Models\SaleItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    // ─────────────────────────────────────────────
    // DAILY SALES
    // ─────────────────────────────────────────────
    public function daily()
    {
        $today = Carbon::today();

        $salesQuery = Sale::with('customer')
            ->whereDate('created_at', $today)
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc');

        $sales = $salesQuery->get();
        $totalSales = (clone $salesQuery)->sum('total_amount');

        $expenseQuery = Expense::whereDate('created_at', $today);
        $expenses = $expenseQuery->get();
        $totalExpenses = (clone $expenseQuery)->sum('amount');

        $netProfit = $totalSales - $totalExpenses;

        return view('reports.daily', compact(
            'sales',
            'totalSales',
            'totalExpenses',
            'expenses',
            'netProfit'
        ));
    }

    // ─────────────────────────────────────────────
    // MONTHLY SALES
    // ─────────────────────────────────────────────
    public function monthly(Request $request)
    {
        $month = $request->month ? Carbon::parse($request->month) : Carbon::now()->startOfMonth();
        $year = $month->year;
        $mon = $month->month;

        $dailyData = Sale::where('status', 'completed')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $mon)
            ->selectRaw('DATE(created_at) as sale_date, SUM(total_amount) as total, COUNT(*) as orders')
            ->groupBy('sale_date')
            ->orderBy('sale_date')
            ->get();

        $totalSales = $dailyData->sum('total');
        $totalOrders = $dailyData->sum('orders');

        $totalExpenses = Expense::whereYear('expense_date', $year)
            ->whereMonth('expense_date', $mon)
            ->sum('amount');

        $totalProfit = Sale::where('status', 'completed')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $mon)
            ->sum('total_amount'); // fallback safe

        $netProfit = $totalProfit - $totalExpenses;

        return view('reports.monthly', compact(
            'dailyData',
            'totalSales',
            'totalOrders',
            'totalExpenses',
            'totalProfit',
            'netProfit',
            'month'
        ));
    }

    // ─────────────────────────────────────────────
    // PROFIT & LOSS
    // ─────────────────────────────────────────────
    public function profitLoss(Request $request)
    {
        $year = $request->year ?? now()->year;

        $monthlyData = collect(range(1, 12))->map(function ($m) use ($year) {

            $sales = Sale::where('status', 'completed')
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $m)
                ->get();

            $revenue = $sales->sum('total_amount');

            $expenses = Expense::whereYear('expense_date', $year)
                ->whereMonth('expense_date', $m)
                ->sum('amount');

            return [
                'month' => Carbon::create($year, $m, 1)->format('M'),
                'revenue' => $revenue,
                'expenses' => $expenses,
                'net_profit' => $revenue - $expenses,
            ];
        });

        $totals = [
            'revenue' => $monthlyData->sum('revenue'),
            'expenses' => $monthlyData->sum('expenses'),
            'net_profit' => $monthlyData->sum('net_profit'),
        ];

        return view('reports.profit_loss', compact('monthlyData', 'totals', 'year'));
    }

    // ─────────────────────────────────────────────
    // TOP PRODUCTS
    // ─────────────────────────────────────────────
    public function topProducts(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from) : Carbon::now()->startOfMonth();
        $to = $request->to ? Carbon::parse($request->to) : Carbon::now();

        $products = SaleItem::with('product.category')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.status', 'completed')
            ->whereBetween('sales.created_at', [$from, $to])
            ->select(
                'product_id',
                DB::raw('SUM(quantity) as qty_sold'),
                DB::raw('SUM(total) as revenue')
            )
            ->groupBy('product_id')
            ->orderByDesc('qty_sold')
            ->limit(20)
            ->get();

        return view('reports.top_products', compact('products', 'from', 'to'));
    }

    // ─────────────────────────────────────────────
    // PDF EXPORT
    // ─────────────────────────────────────────────
    public function exportPdf(Request $request, string $type)
    {
        $date = Carbon::today();

        if ($type === 'daily') {

            $sales = Sale::with(['customer', 'user'])
                ->whereDate('created_at', $date)
                ->where('status', 'completed')
                ->get();

            $pdf = Pdf::loadView('reports.pdf.daily', compact('sales', 'date'));

            return $pdf->download("daily-report-{$date->format('Y-m-d')}.pdf");
        }

        return back()->with('error', 'Invalid report type.');
    }

    // ─────────────────────────────────────────────
    // EXCEL EXPORT
    // ─────────────────────────────────────────────
    public function exportExcel(Request $request)
    {
        $from = $request->from ?? now()->startOfMonth()->toDateString();
        $to = $request->to ?? now()->toDateString();

        return Excel::download(
            new SalesReportExport($from, $to),
            "sales-{$from}-{$to}.xlsx"
        );
    }
}
