@extends('layouts.app')

@section('title', 'Sales')
@section('page-title', 'Sales Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Sales Records</h5>

    <div class="text-end">
        <h6 class="mb-0">Total Sales:</h6>
        <span class="fw-bold text-success">
            KES {{ number_format($total, 2) }}
        </span>
    </div>
</div>

<div class="stat-card">
    <div class="table-responsive">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#Invoice</th>
                    <th>Customer</th>
                    <th>Cashier</th>
                    <th>Payment Method</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            @forelse($sales as $sale)

                <tr>

                    <td>
                        <code>{{ $sale->invoice_number }}</code>
                    </td>

                    <td>
                        {{ $sale->customer->name ?? 'Walk-in Customer' }}
                    </td>

                    <td>
                        {{ $sale->user->name ?? 'N/A' }}
                    </td>

                    <td>
                        <span class="badge bg-info text-dark">
                            {{ ucfirst($sale->payment_method) }}
                        </span>
                    </td>

                    <td class="fw-semibold">
                        KES {{ number_format($sale->total_amount, 2) }}
                    </td>

                    <td>
                        {{ $sale->created_at->format('d M Y H:i') }}
                    </td>

                    <td>
                        <a href="{{ route('sales.show', $sale->id) }}"
                           class="btn btn-sm btn-outline-primary">
                            View
                        </a>

                        @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                        <form action="{{ route('sales.refund', $sale->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Refund this sale?')">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger">
                                Refund
                            </button>
                        </form>
                        @endif
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        No sales found.
                    </td>
                </tr>

            @endforelse

            </tbody>
        </table>

    </div>

    <div class="mt-3">
        {{ $sales->links() }}
    </div>

</div>

@endsection