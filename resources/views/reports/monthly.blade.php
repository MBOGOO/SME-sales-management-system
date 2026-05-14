@extends('layouts.app')

@section('title', 'Monthly Report')
@section('page-title', 'Monthly Performance Report')

@section('content')

<div class="row">

    <!-- SALES -->
    <div class="col-md-4">
        <div class="stat-card text-center">
            <h6>Total Monthly Sales</h6>
            <h3 class="text-success">
                KES {{ number_format($totalSales ?? 0, 2) }}
            </h3>
        </div>
    </div>

    <!-- EXPENSES -->
    <div class="col-md-4">
        <div class="stat-card text-center">
            <h6>Total Monthly Expenses</h6>
            <h3 class="text-danger">
                KES {{ number_format($totalExpenses ?? 0, 2) }}
            </h3>
        </div>
    </div>

    <!-- PROFIT -->
    <div class="col-md-4">
        <div class="stat-card text-center">
            <h6>Monthly Profit</h6>
            <h3 class="text-primary">
                KES {{ number_format(($totalSales ?? 0) - ($totalExpenses ?? 0), 2) }}
            </h3>
        </div>
    </div>

</div>

<hr>

<div class="stat-card">

    <h5>Monthly Sales Breakdown</h5>

    <div class="table-responsive">

        <table class="table table-hover mt-3">

            <thead class="table-light">
                <tr>
                    <th>Month</th>
                    <th>Total Sales</th>
                    <th>Total Expenses</th>
                    <th>Profit</th>
                </tr>
            </thead>

            <tbody>

            @forelse($monthlyData ?? [] as $data)

                <tr>
                    <td>{{ $data->month }}</td>
                    <td class="text-success">KES {{ number_format($data->sales, 2) }}</td>
                    <td class="text-danger">KES {{ number_format($data->expenses, 2) }}</td>
                    <td class="text-primary fw-semibold">
                        KES {{ number_format($data->sales - $data->expenses, 2) }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        No monthly data available
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection