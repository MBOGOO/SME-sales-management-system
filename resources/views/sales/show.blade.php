@extends('layouts.app')

@section('title', 'Sale Details')
@section('page-title', 'Sale Details')

@section('content')
<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Sale Details</h5>
        </div>

        <div class="card-body">

            {{-- SALE INFO --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Receipt No:</strong> {{ $sale->receipt_no ?? 'N/A' }}</p>
                    <p><strong>Date:</strong> {{ $sale->created_at }}</p>
                </div>

                <div class="col-md-6 text-md-end">
                    <p><strong>Customer:</strong> {{ $sale->customer_name ?? 'Walk-in' }}</p>
                    <p><strong>Cashier:</strong> {{ $sale->user->name ?? 'System' }}</p>
                </div>
            </div>

            <hr>

            {{-- ITEMS --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sale->items ?? [] as $item)
                            <tr>
                                <td>{{ $item->product->name ?? 'Product' }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>{{ number_format($item->price, 2) }}</td>
                                <td>{{ number_format($item->qty * $item->price, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    No items found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <hr>

            {{-- TOTALS --}}
            <div class="text-end">
                <p><strong>Subtotal:</strong> {{ number_format($sale->subtotal ?? 0, 2) }}</p>
                <p><strong>VAT:</strong> {{ number_format($sale->vat ?? 0, 2) }}</p>
                <h5><strong>Total:</strong> {{ number_format($sale->total ?? 0, 2) }}</h5>
            </div>

            <hr>

            {{-- ACTIONS --}}
            <div class="d-flex gap-2">

                <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                    Back
                </a>

                <a href="{{ route('sales.receipt', $sale->id) }}" class="btn btn-dark">
                    Print Receipt
                </a>

            </div>

        </div>
    </div>

</div>
@endsection