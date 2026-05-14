@extends('layouts.app')
@section('title', 'Products')
@section('page-title', 'Product Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex gap-2">
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Add Product
        </a>
        {{-- <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-tags me-1"></i>Categories
        </a> --}}
    </div>
    <form class="d-flex gap-2">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="{{ request('search') }}">
        <select name="category_id" class="form-select form-select-sm">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="stock_filter" class="form-select form-select-sm" style="min-width:120px;">
            <option value="">All Stock</option>
            <option value="low" {{ request('stock_filter') === 'low' ? 'selected' : '' }}>Low Stock</option>
            <option value="out" {{ request('stock_filter') === 'out' ? 'selected' : '' }}>Out of Stock</option>
        </select>
        <button class="btn btn-sm btn-outline-primary">Filter</button>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
    </form>
</div>

<div class="stat-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th>Buy Price</th>
                    <th>Sell Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $i => $product)
                <tr class="{{ $product->isOutOfStock() ? 'out-of-stock-row' : ($product->isLowStock() ? 'low-stock-row' : '') }}">
                    <td>{{ $products->firstItem() + $i }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($product->image)
                            <img src="{{ $product->image_url }}" class="rounded" style="width:36px;height:36px;object-fit:cover;">
                            @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                                <i class="bi bi-box text-muted"></i>
                            </div>
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $product->name }}</div>
                                <div class="text-muted small">{{ $product->unit }}</div>
                            </div>
                        </div>
                    </td>
                    <td><code>{{ $product->sku }}</code></td>
                    <td><span class="badge bg-light text-dark border">{{ $product->category?->name }}</span></td>
                    <td>KES {{ number_format($product->buying_price, 2) }}</td>
                    <td class="fw-semibold">KES {{ number_format($product->selling_price, 2) }}</td>
                    <td>
                        @if($product->isOutOfStock())
                            <span class="badge bg-danger">OUT OF STOCK</span>
                        @elseif($product->isLowStock())
                            <span class="badge bg-warning text-dark">LOW: {{ $product->stock_quantity }}</span>
                        @else
                            <span class="text-success fw-semibold">{{ $product->stock_quantity }}</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-info" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if(auth()->user()->isInventoryStaff())
                            <button class="btn btn-sm btn-outline-warning" title="Adjust Stock"
                                data-bs-toggle="modal" data-bs-target="#stockModal{{ $product->id }}">
                                <i class="bi bi-arrow-repeat"></i>
                            </button>
                            @endif
                            @if(auth()->user()->isAdmin())
                            <form action="{{ route('products.destroy', $product) }}" method="POST"
                                onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>

                {{-- Stock Adjust Modal --}}
                <div class="modal fade" id="stockModal{{ $product->id }}" tabindex="-1">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6 class="modal-title">Adjust Stock: {{ Str::limit($product->name, 20) }}</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('products.adjust-stock', $product) }}" method="POST">
                                @csrf
                                <div class="modal-body">
                                    <div class="mb-2">
                                        <label class="form-label small">Type</label>
                                        <select name="type" class="form-select form-select-sm">
                                            <option value="purchase">Purchase (Add)</option>
                                            <option value="adjustment">Adjustment</option>
                                            <option value="return">Return</option>
                                            <option value="damage">Damage (Remove)</option>
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small">Quantity</label>
                                        <input type="number" name="quantity" class="form-control form-control-sm" min="1" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small">Notes</label>
                                        <textarea name="notes" class="form-control form-control-sm" rows="2"></textarea>
                                    </div>
                                    <div class="alert alert-info py-1 small">
                                        Current Stock: <strong>{{ $product->stock_quantity }}</strong>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="bi bi-box fs-1 d-block opacity-25 mb-2"></i>
                        No products found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</div>
@endsection