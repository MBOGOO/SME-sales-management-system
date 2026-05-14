<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier']);

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('sku', 'like', "%{$request->search}%")
                    ->orWhere('barcode', 'like', "%{$request->search}%");
            });
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->stock_filter === 'low') {
            $query->whereColumn('stock_quantity', '<=', 'low_stock_threshold');
        } elseif ($request->stock_filter === 'out') {
            $query->where('stock_quantity', '<=', 0);
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::where('is_active', true)->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $suppliers = Supplier::where('is_active', true)->get();

        return view('products.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'buying_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'unit' => 'required|string',
            'barcode' => 'nullable|string|unique:products',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        // SKU auto-generation
        $data['sku'] = 'SKU-'.strtoupper(Str::random(8));

        // VAT-INCLUSIVE PRICE (NO CHANGE, but enforced cleanly)
        $data['selling_price'] = round($data['selling_price'], 2);

        // Image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        AuditLog::log('created_product', $product, [], $product->toArray());

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'supplier', 'stockMovements.user']);

        $monthlySales = $product->saleItems()
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.status', 'completed')
            ->selectRaw('MONTH(sales.created_at) as month, SUM(sale_items.quantity) as qty')
            ->groupBy('month')
            ->pluck('qty', 'month');

        return view('products.show', compact('product', 'monthlySales'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();
        $suppliers = Supplier::where('is_active', true)->get();

        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'buying_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'unit' => 'required|string',
            'barcode' => 'nullable|string|unique:products,barcode,'.$product->id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        $old = $product->toArray();

        // VAT-INCLUSIVE PRICE SAFE UPDATE
        $data['selling_price'] = round($data['selling_price'], 2);

        // Image replacement
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        AuditLog::log('updated_product', $product, $old, $product->fresh()->toArray());

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->saleItems()->count() > 0) {
            return back()->with('error', 'Cannot delete product with sales history.');
        }

        AuditLog::log('deleted_product', $product, $product->toArray(), []);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted.');
    }

    public function adjustStock(Request $request, Product $product)
    {
        $data = $request->validate([
            'type' => 'required|in:purchase,adjustment,return,damage',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        if (in_array($data['type'], ['damage', 'adjustment']) && $data['quantity'] > $product->stock_quantity) {
            return back()->with('error', 'Insufficient stock for this operation.');
        }

        $qty = in_array($data['type'], ['sale', 'damage']) ? -$data['quantity'] : $data['quantity'];

        $product->addStock(abs($qty), auth()->id(), $data['type'], $data['notes'] ?? null);

        AuditLog::log('adjusted_stock', $product);

        return back()->with('success', 'Stock adjusted successfully.');
    }
}
