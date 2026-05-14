@extends('layouts.app')

@section('title', 'Customer Details')
@section('page-title', 'Customer Details')

@section('content')
<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Customer Details</h5>
        </div>

        <div class="card-body">

            {{-- CUSTOMER INFO --}}
            <div class="row mb-3">

                <div class="col-md-6">
                    <p><strong>Name:</strong> {{ $customer->name }}</p>
                    <p><strong>Email:</strong> {{ $customer->email ?? 'N/A' }}</p>
                    <p><strong>Phone:</strong> {{ $customer->phone ?? 'N/A' }}</p>
                </div>

                <div class="col-md-6 text-md-end">
                    <p><strong>Location:</strong> {{ $customer->location ?? 'N/A' }}</p>
                    <p><strong>Status:</strong>
                        @if($customer->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </p>
                    <p><strong>Joined:</strong> {{ $customer->created_at }}</p>
                </div>

            </div>

            <hr>

            {{-- SALES HISTORY (if exists) --}}
            <h6>Purchase History</h6>

            <table class="table table-bordered table-sm">

                <thead class="table-dark">
                    <tr>
                        <th>Receipt</th>
                        <th>Date</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($customer->sales ?? [] as $sale)
                        <tr>
                            <td>{{ $sale->receipt_no }}</td>
                            <td>{{ $sale->created_at }}</td>
                            <td>{{ number_format($sale->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                No purchase history
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            <hr>

            <div class="d-flex gap-2">

                <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                    Back
                </a>

                <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-warning">
                    Edit Customer
                </a>

            </div>

        </div>
    </div>

</div>
@endsection