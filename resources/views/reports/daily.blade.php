@extends('layouts.app')

@section('title', 'Daily Report')
@section('page-title', 'Sales & Profit Report')

@section('content')

<div class="row">

    <!-- SALES CARD -->
    <div class="col-md-4">
        <div class="stat-card text-center">
            <h6>Total Sales</h6>
            <h3 class="text-success">KES {{ number_format($totalSales ?? 0, 2) }}</h3>
        </div>
    </div>

    <!-- EXPENSES CARD -->
    <div class="col-md-4">
        <div class="stat-card text-center">
            <h6>Total Expenses</h6>
            <h3 class="text-danger">KES {{ number_format($totalExpenses ?? 0, 2) }}</h3>
        </div>
    </div>

    <!-- PROFIT CARD -->
    <div class="col-md-4">
        <div class="stat-card text-center">
            <h6>Net Profit</h6>
            <h3 class="text-primary">
                KES {{ number_format(($totalSales ?? 0) - ($totalExpenses ?? 0), 2) }}
            </h3>
        </div>
    </div>

</div>

<hr>

<div class="stat-card">

    <h5>Recent Sales</h5>

    <table class="table table-hover mt-3">

        <thead class="table-light">
            <tr>
                <th>Invoice</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>

        @forelse($sales ?? [] as $sale)

            <tr>
                <td>{{ $sale->invoice_number }}</td>
                <td>{{ $sale->customer->name ?? 'Walk-in' }}</td>
                <td>KES {{ number_format($sale->total_amount, 2) }}</td>
                <td>{{ $sale->created_at->format('d M Y') }}</td>
            </tr>

        @empty

            <tr>
                <td colspan="4" class="text-center text-muted py-4">
                    No sales today
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection