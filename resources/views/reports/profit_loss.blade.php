@extends('layouts.app')

@section('title', 'Profit & Loss')
@section('page-title', 'Profit & Loss Report')

@section('content')

<div class="row">

    <!-- TOTAL SALES -->
    <div class="col-md-4">
        <div class="stat-card text-center">
            <h6>Total Sales</h6>
            <h3 class="text-success">
                KES {{ number_format($totalSales ?? 0, 2) }}
            </h3>
        </div>
    </div>

    <!-- TOTAL EXPENSES -->
    <div class="col-md-4">
        <div class="stat-card text-center">
            <h6>Total Expenses</h6>
            <h3 class="text-danger">
                KES {{ number_format($totalExpenses ?? 0, 2) }}
            </h3>
        </div>
    </div>

    <!-- NET PROFIT / LOSS -->
    <div class="col-md-4">
        <div class="stat-card text-center">

            <h6>Net Result</h6>

            @php
                $profit = ($totalSales ?? 0) - ($totalExpenses ?? 0);
            @endphp

            @if($profit >= 0)
                <h3 class="text-primary">
                    PROFIT: KES {{ number_format($profit, 2) }}
                </h3>
            @else
                <h3 class="text-danger">
                    LOSS: KES {{ number_format(abs($profit), 2) }}
                </h3>
            @endif

        </div>
    </div>

</div>

<hr>

<div class="stat-card">

    <h5>Detailed Breakdown</h5>

    <table class="table table-hover mt-3">

        <thead class="table-light">
            <tr>
                <th>Description</th>
                <th>Amount</th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td>Total Sales</td>
                <td class="text-success">KES {{ number_format($totalSales ?? 0, 2) }}</td>
            </tr>

            <tr>
                <td>Total Expenses</td>
                <td class="text-danger">KES {{ number_format($totalExpenses ?? 0, 2) }}</td>
            </tr>

            <tr>
                <td><strong>Net Result</strong></td>
                <td class="fw-bold">
                    KES {{ number_format(($totalSales ?? 0) - ($totalExpenses ?? 0), 2) }}
                </td>
            </tr>

        </tbody>

    </table>

</div>

@endsection