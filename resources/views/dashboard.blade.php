@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
{{-- ── Stat Cards ──────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small">Today's Sales</div>
                    <div class="fs-4 fw-bold mt-1">KES {{ number_format($todaySales, 2) }}</div>
                    <div class="text-muted small mt-1">{{ $todayOrders }} orders</div>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-currency-exchange"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small">Today's Profit</div>
                    <div class="fs-4 fw-bold mt-1 {{ $todayProfit >= 0 ? 'text-success' : 'text-danger' }}">
                        KES {{ number_format($todayProfit, 2) }}
                    </div>
                    <div class="text-muted small mt-1">Gross profit</div>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-graph-up"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small">Month Revenue</div>
                    <div class="fs-4 fw-bold mt-1">KES {{ number_format($monthSales, 2) }}</div>
                    <div class="text-muted small mt-1">Exp: KES {{ number_format($monthExpenses, 2) }}</div>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-calendar-month"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small">Products</div>
                    <div class="fs-4 fw-bold mt-1">{{ $totalProducts }}</div>
                    <div class="text-muted small mt-1">
                        <span class="text-danger">{{ $outOfStock }} out</span> ·
                        <span class="text-warning">{{ $lowStockProducts->count() }} low</span>
                    </div>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Sales Chart --}}
    <div class="col-lg-8">
        <div class="stat-card">
            <div class="d-flex justify-content-between mb-3">
                <h6 class="fw-semibold mb-0">Sales Trend (Last 12 Months)</h6>
            </div>
            <canvas id="salesChart" height="100"></canvas>
        </div>
    </div>

    {{-- Top Products --}}
    <div class="col-lg-4">
        <div class="stat-card h-100">
            <h6 class="fw-semibold mb-3">Top Products This Month</h6>
            @forelse($topProducts as $i => $tp)
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center me-3"
                    style="width:32px;height:32px;font-size:12px;">{{ $i+1 }}</div>
                <div class="flex-grow-1 overflow-hidden">
                    <div class="fw-semibold text-truncate small">{{ $tp->product?->name ?? 'N/A' }}</div>
                    <div class="text-muted" style="font-size:11px;">{{ number_format($tp->qty_sold) }} sold</div>
                </div>
                <div class="text-end">
                    <div class="fw-semibold small">KES {{ number_format($tp->revenue, 0) }}</div>
                </div>
            </div>
            @empty
            <p class="text-muted small text-center mt-4">No sales this month</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Low Stock Alert --}}
@if($lowStockProducts->count() > 0)
<div class="row mt-3">
    <div class="col-12">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-semibold mb-0 text-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>Low Stock Alert
                </h6>
                <a href="{{ route('products.index', ['stock_filter'=>'low']) }}" class="btn btn-sm btn-outline-warning">View All</a>
            </div>
            <div class="row g-2">
                @foreach($lowStockProducts->take(6) as $p)
                <div class="col-md-4 col-lg-2">
                    <div class="border rounded p-2 text-center {{ $p->isOutOfStock() ? 'border-danger bg-danger bg-opacity-10' : 'border-warning bg-warning bg-opacity-10' }}">
                        <div class="fw-semibold small text-truncate">{{ $p->name }}</div>
                        <div class="fs-5 fw-bold {{ $p->isOutOfStock() ? 'text-danger' : 'text-warning' }}">{{ $p->stock_quantity }}</div>
                        <div class="text-muted" style="font-size:10px;">{{ $p->unit }}(s) left</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

{{-- Recent Sales --}}
<div class="row mt-3">
    <div class="col-12">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-semibold mb-0">Recent Sales</h6>
                <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Cashier</th>
                            <th>Payment</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentSales as $sale)
                        <tr>
                            <td><a href="{{ route('sales.show', $sale) }}" class="fw-semibold text-primary">{{ $sale->invoice_number }}</a></td>
                            <td>{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                            <td>{{ $sale->user->name }}</td>
                            <td>
                                @php $pm = ['cash'=>'success','mpesa'=>'info','card'=>'primary','credit'=>'warning']; @endphp
                                <span class="badge bg-{{ $pm[$sale->payment_method] ?? 'secondary' }}">
                                    {{ strtoupper($sale->payment_method) }}
                                </span>
                            </td>
                            <td class="fw-semibold">KES {{ number_format($sale->total_amount, 2) }}</td>
                            <td>
                                @php $st = ['completed'=>'success','refunded'=>'danger','pending'=>'warning']; @endphp
                                <span class="badge bg-{{ $st[$sale->status] }}">{{ ucfirst($sale->status) }}</span>
                            </td>
                            <td class="text-muted small">{{ $sale->created_at->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const chartData = @json($chartData);
const labels    = chartData.map(d => d.month);
const totals    = chartData.map(d => parseFloat(d.total));

new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'Revenue (KES)',
            data: totals,
            backgroundColor: 'rgba(13,110,253,.2)',
            borderColor: '#0d6efd',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: v => 'KES ' + v.toLocaleString()
                }
            }
        }
    }
});
</script>
@endpush