<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    // ─────────────────────────────────────────────
    // POS PAGE
    // ─────────────────────────────────────────────
    public function pos()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->get();

        $customers = Customer::where('is_active', true)->get();
        $cart = session()->get('cart', []);

        return view('sales.pos', compact('products', 'customers', 'cart'));
    }

    // ─────────────────────────────────────────────
    // ADD TO CART
    // ─────────────────────────────────────────────
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock_quantity < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => "Only {$product->stock_quantity} in stock.",
            ]);
        }

        $cart = session()->get('cart', []);
        $key = 'product_'.$product->id;

        if (isset($cart[$key])) {
            $newQty = $cart[$key]['quantity'] + $request->quantity;

            if ($newQty > $product->stock_quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stock exceeded.',
                ]);
            }

            $cart[$key]['quantity'] = $newQty;
            $cart[$key]['total'] = round($newQty * $cart[$key]['unit_price'], 2);
        } else {
            $cart[$key] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'unit_price' => (float) $product->selling_price,
                'buying_price' => (float) $product->buying_price,
                'quantity' => (int) $request->quantity,
                'discount' => 0,
                'total' => round($request->quantity * $product->selling_price, 2),
                'unit' => $product->unit,
                'max_stock' => $product->stock_quantity,
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'cart' => array_values($cart),
            'cart_total' => array_sum(array_column($cart, 'total')),
        ]);
    }

    // ─────────────────────────────────────────────
    // UPDATE CART
    // ─────────────────────────────────────────────
    public function updateCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity' => 'required|integer|min:1',
            'discount' => 'nullable|numeric|min:0',
        ]);

        $cart = session()->get('cart', []);
        $key = 'product_'.$request->product_id;

        if (isset($cart[$key])) {

            $product = Product::findOrFail($request->product_id);

            if ($request->quantity > $product->stock_quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock.',
                ]);
            }

            $cart[$key]['quantity'] = (int) $request->quantity;
            $cart[$key]['discount'] = (float) ($request->discount ?? 0);

            $cart[$key]['total'] = round(
                ($cart[$key]['unit_price'] * $cart[$key]['quantity'])
                - $cart[$key]['discount'],
                2
            );

            session()->put('cart', $cart);
        }

        return response()->json([
            'success' => true,
            'cart' => array_values($cart),
            'cart_total' => array_sum(array_column($cart, 'total')),
        ]);
    }

    // ─────────────────────────────────────────────
    // REMOVE CART ITEM
    // ─────────────────────────────────────────────
    public function removeFromCart(Request $request)
    {
        $cart = session()->get('cart', []);
        $key = 'product_'.$request->product_id;

        unset($cart[$key]);

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'cart' => array_values($cart),
            'cart_total' => array_sum(array_column($cart, 'total')),
        ]);
    }

    // ─────────────────────────────────────────────
    // CLEAR CART
    // ─────────────────────────────────────────────
    public function clearCart()
    {
        session()->forget('cart');

        return response()->json(['success' => true]);
    }

    // ─────────────────────────────────────────────
    // CHECKOUT (FULL FIXED WORKING VERSION)
    // ─────────────────────────────────────────────
    public function checkout(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => 'required|in:cash,mpesa,card,credit',
            'paid_amount' => 'required|numeric|min:0',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
            'mpesa_reference' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Cart is empty.');
        }

        DB::beginTransaction();

        try {

            // ── CALCULATIONS ─────────────────────────────
            $subtotal = array_sum(array_column($cart, 'total'));

            $discountPercent = (float) ($data['discount_percent'] ?? 0);
            $discountAmount = round($subtotal * ($discountPercent / 100), 2);

            $afterDiscount = $subtotal - $discountAmount;

            $taxPercent = (float) ($data['tax_percent'] ?? 0);
            $taxAmount = round($afterDiscount * ($taxPercent / 100), 2);

            $totalAmount = $afterDiscount + $taxAmount;

            $paidAmount = (float) ($data['paid_amount'] ?? 0);
            $changeAmount = max(0, $paidAmount - $totalAmount);

            // ── PAYMENT STATUS ───────────────────────────
            $paymentStatus = 'paid';

            if ($data['payment_method'] === 'credit') {
                $paymentStatus = 'credit';
            } elseif ($paidAmount < $totalAmount) {
                $paymentStatus = 'partial';
            }

            // ── CREATE SALE ──────────────────────────────
            $sale = Sale::create([
                'invoice_number' => Sale::generateInvoiceNumber(),
                'customer_id' => $data['customer_id'] ?? null,
                'user_id' => auth()->id(),

                'subtotal' => $subtotal,
                'discount_percent' => $discountPercent,
                'discount_amount' => $discountAmount,

                'tax_percent' => $taxPercent,
                'tax_amount' => $taxAmount,

                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,

                'payment_method' => $data['payment_method'],
                'mpesa_reference' => $data['mpesa_reference'] ?? null,

                'payment_status' => $paymentStatus,
                'status' => 'completed',
                'notes' => $data['notes'] ?? null,
            ]);

            // ── SALE ITEMS + STOCK ───────────────────────
            foreach ($cart as $item) {

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'buying_price' => $item['buying_price'],
                    'discount' => $item['discount'],
                    'total' => $item['total'],
                ]);

                $product = Product::findOrFail($item['product_id']);

                $product->deductStock(
                    $item['quantity'],
                    auth()->id(),
                    Sale::class,
                    $sale->id
                );
            }

            // ── CUSTOMER BALANCE ─────────────────────────
            if ($data['customer_id'] && $paymentStatus === 'credit') {
                Customer::find($data['customer_id'])
                    ->increment('current_balance', $totalAmount);
            } elseif ($data['customer_id'] && $paymentStatus === 'partial') {
                Customer::find($data['customer_id'])
                    ->increment('current_balance', ($totalAmount - $paidAmount));
            }

            session()->forget('cart');

            DB::commit();

            AuditLog::log('completed_sale', $sale);

            return redirect()->route('sales.receipt', $sale->id)
                ->with('success', 'Sale completed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Sale failed: '.$e->getMessage());
        }
    }

    // ─────────────────────────────────────────────
    // OTHER METHODS (UNCHANGED)
    // ─────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'user'])->latest();

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->payment_method) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->search) {
            $query->where('invoice_number', 'like', "%{$request->search}%");
        }

        $sales = $query->paginate(20)->withQueryString();
        $total = $query->sum('total_amount');

        return view('sales.index', compact('sales', 'total'));
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.product']);

        return view('sales.show', compact('sale'));
    }

    public function receipt(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.product']);

        return view('sales.receipt', compact('sale'));
    }

    public function receiptPdf(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.product']);

        $pdf = Pdf::loadView('sales.receipt_pdf', compact('sale'))
            ->setPaper('a5');

        return $pdf->download('receipt-'.$sale->invoice_number.'.pdf');
    }

    public function refund(Sale $sale)
    {
        if ($sale->status === 'refunded') {
            return back()->with('error', 'Sale already refunded.');
        }

        DB::beginTransaction();

        try {

            foreach ($sale->items as $item) {
                $item->product->addStock(
                    $item->quantity,
                    auth()->id(),
                    'return',
                    'Refund for '.$sale->invoice_number
                );
            }

            $sale->update(['status' => 'refunded']);

            DB::commit();

            AuditLog::log('refunded_sale', $sale);

            return back()->with('success', 'Sale refunded successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', 'Refund failed: '.$e->getMessage());
        }
    }
}
