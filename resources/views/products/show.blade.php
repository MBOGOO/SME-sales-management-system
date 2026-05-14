@extends('layouts.app')

@section('title', 'Product Details')
@section('page-title', 'Product Details')

@section('content')
<div class="container-fluid">

    <div class="row">

        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Product Information</h5>
                </div>

                <div class="card-body">

                    <h4>{{ $product->name }}</h4>

                    <p class="text-muted">{{ $product->description ?? 'No description available' }}</p>

                    <hr>

                    <p><strong>SKU:</strong> {{ $product->sku ?? 'N/A' }}</p>

                    <p><strong>Price:</strong> KES {{ number_format($product->price, 2) }}</p>

                    <p><strong>Stock:</strong> {{ $product->stock ?? 0 }}</p>

                    <p>
                        <strong>Status:</strong>
                        @if(($product->stock ?? 0) > 0)
                            <span class="badge bg-success">In Stock</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </p>

                </div>
            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h6 class="mb-0">Quick Actions</h6>
                </div>

                <div class="card-body d-grid gap-2">

                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">
                        Edit Product
                    </a>

                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        Back to Products
                    </a>

                    <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                          onsubmit="return confirm('Delete this product?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger w-100">
                            Delete Product
                        </button>
                    </form>

                </div>
            </div>

        </div>

    </div>

</div>
@endsection