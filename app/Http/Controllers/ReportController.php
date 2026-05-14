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
    // ── Daily Sales ────────────────────────────────────────────
    public function daily(Request $request)
    {
        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();

        $sales = Sale::with(['customer', 'user', 'items'])
            ->whereDate('created_at', $date)
            ->where('status', 'completed')
            ->get();

        $summary = [
            'total_sales' => $sales->sum('total_amount'),
            'total_profit' => $sales->sum('profit'),
            'total_orders' => $sales->count(),
            'cash_sales' => $sales->where('payment_method', 'cash')->sum('total_amount'),
            'mpesa_sales' => $sales->where('payment_method', 'mpesa')->sum('total_amount'),
            'card_sales' => $sales->where('payment_method', 'card')->sum('total_amount'),
            'credit_sales' => $sales->where('payment_method', 'credit')->sum('total_amount'),
        ];

        return view('reports.daily', compact('sales', 'summary', 'date'));
    }

    // ── Monthly Sales ──────────────────────────────────────────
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
        $totalExpenses = Expense::whereYear('expense_date', $year)->whereMonth('expense_date', $mon)->sum('amount');

        // gross profit estimation
        $totalProfit = Sale::with('items')
            ->where('status', 'completed')
            ->whereYear('created_at', $year)->whereMonth('created_at', $mon)
            ->get()->sum('profit');

        $netProfit = $totalProfit - $totalExpenses;

        return view('reports.monthly', compact(
            'dailyData', 'totalSales', 'totalOrders',
            'totalExpenses', 'totalProfit', 'netProfit', 'month'
        ));
    }

    // ── Profit & Loss ──────────────────────────────────────────
    public function profitLoss(Request $request)
    {
        $year = $request->year ?? now()->year;

        $monthlyData = collect(range(1, 12))->map(function ($m) use ($year) {
            $sales = Sale::where('status', 'completed')
                ->whereYear('created_at', $year)->whereMonth('created_at', $m)->get();
            $revenue = $sales->sum('total_amount');
            $profit = $sales->sum('profit');
            $expenses = Expense::whereYear('expense_date', $year)->whereMonth('expense_date', $m)->sum('amount');

            return [
                'month' => Carbon::create($year, $m, 1)->format('M'),
                'revenue' => $revenue,
                'gross_profit' => $profit,
                'expenses' => $expenses,
                'net_profit' => $profit - $expenses,
            ];
        });

        $totals = [
            'revenue' => $monthlyData->sum('revenue'),
            'gross_profit' => $monthlyData->sum('gross_profit'),
            'expenses' => $monthlyData->sum('expenses'),
            'net_profit' => $monthlyData->sum('net_profit'),
        ];

        return view('reports.profit_loss', compact('monthlyData', 'totals', 'year'));
    }

    // ── Top Selling Products ───────────────────────────────────
    public function topProducts(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from) : Carbon::now()->startOfMonth();
        $to = $request->to ? Carbon::parse($request->to) : Carbon::now();

        $products = SaleItem::with('product.category')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.status', 'completed')
            ->whereBetween('sales.created_at', [$from->startOfDay(), $to->endOfDay()])
            ->select(
                'product_id',
                DB::raw('SUM(quantity) as qty_sold'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('SUM((sale_items.unit_price - sale_items.buying_price) * sale_items.quantity) as profit')
            )
            ->groupBy('product_id')
            ->orderByDesc('qty_sold')
            ->limit(20)
            ->get();

        return view('reports.top_products', compact('products', 'from', 'to'));
    }

    // ── PDF Export ─────────────────────────────────────────────
    public function exportPdf(Request $request, string $type)
    {
        switch ($type) {
            case 'daily':
                $date = $request->date ? Carbon::parse($request->date) : Carbon::today();
                $sales = Sale::with(['customer', 'user', 'items'])
                    ->whereDate('created_at', $date)->where('status', 'completed')->get();
                $pdf = Pdf::loadView('reports.pdf.daily', compact('sales', 'date'));

                return $pdf->download("daily-report-{$date->format('Y-m-d')}.pdf");

            case 'monthly':
                $month = $request->month ? Carbon::parse($request->month) : Carbon::now()->startOfMonth();
                $pdf = Pdf::loadView('reports.pdf.monthly', ['month' => $month]);

                return $pdf->download("monthly-report-{$month->format('Y-m')}.pdf");

            default:
                return back()->with('error', 'Invalid report type.');
        }
    }

    // ── Excel Export ───────────────────────────────────────────
    public function exportExcel(Request $request)
    {
        $from = $request->from ?? now()->startOfMonth()->toDateString();
        $to = $request->to ?? now()->toDateString();

        return Excel::download(new SalesReportExport($from, $to), "sales-{$from}-{$to}.xlsx");
    }
}
