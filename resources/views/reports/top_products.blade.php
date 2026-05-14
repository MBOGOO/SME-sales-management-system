@extends('layouts.app')

@section('title', 'Top Products Report')
@section('page-title', 'Top Selling Products')

@section('content')
<div class="container-fluid">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Top Selling Products</h5>
        </div>

        <div class="card-body">

            <div class="alert alert-info">
                This report shows the best performing products based on sales.
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Product Name</th>
                            <th>Quantity Sold</th>
                            <th>Total Revenue</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products ?? [] as $index => $product)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $product->name ?? 'N/A' }}</td>
                                <td>{{ $product->total_qty ?? 0 }}</td>
                                <td>KES {{ number_format($product->total_sales ?? 0, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    No sales data available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection