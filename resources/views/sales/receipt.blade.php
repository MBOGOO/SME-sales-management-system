@extends('layouts.app')
@section('title', 'Receipt - ' . $sale->invoice_number)
@section('page-title', 'Sale Receipt')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        {{-- Action Buttons --}}
        <div class="d-flex gap-2 mb-3">
            <a href="{{ route('pos') }}" class="btn btn-primary">
                <i class="bi bi-cart-plus me-1"></i>New Sale
            </a>
            <a href="{{ route('sales.receipt.pdf', $sale) }}" class="btn btn-outline-danger" target="_blank">
                <i class="bi bi-file-pdf me-1"></i>Download PDF
            </a>
            <button class="btn btn-outline-secondary" onclick="window.print()">
                <i class="bi bi-printer me-1"></i>Print
            </button>
            <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-list me-1"></i>Sales List
            </a>
        </div>

        {{-- Receipt Card --}}
        <div class="stat-card" id="receipt-card">
            <div class="text-center mb-4">
                <h4 class="fw-bold mb-0">SME Sales System</h4>
                <small class="text-muted">Official Receipt</small>
                <hr>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <div class="text-muted small">Invoice No.</div>
                    <div class="fw-bold">{{ $sale->invoice_number }}</div>
                </div>
                <div class="col-6 text-end">
                    <div class="text-muted small">Date</div>
                    <div class="fw-bold">{{ $sale->created_at->format('d M Y, H:i') }}</div>
                </div>
            </div>

            @if($sale->customer)
            <div class="mb-3 p-2 bg-light rounded">
                <div class="text-muted small">Customer</div>
                <div class="fw-semibold">{{ $sale->customer->name }}</div>
                @if($sale->customer->phone)
                <div class="text-muted small">{{ $sale->customer->phone }}</div>
                @endif
            </div>
            @endif

            {{-- Items --}}
            <table class="table table-sm">
                <thead>
                    <tr class="border-top border-bottom">
                        <th>Item</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Price</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $item)
                    <tr>
                        <td>
                            <div class="fw-semibold small">{{ $item->product->name }}</div>
                            <div class="text-muted" style="font-size:11px;">{{ $item->product->sku }}</div>
                        </td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-end fw-semibold">{{ number_format($item->total, 2) }}</td>
                    </tr>
                    @if($item->discount > 0)
                    <tr>
                        <td colspan="3" class="text-end text-muted small">Item discount</td>
                        <td class="text-end text-danger small">-{{ number_format($item->discount, 2) }}</td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>

            <hr>
            {{-- Totals --}}
            <table class="table table-sm table-borderless">
                <tr>
                    <td class="text-muted">Subtotal</td>
                    <td class="text-end">KES {{ number_format($sale->subtotal, 2) }}</td>
                </tr>
                @if($sale->discount_amount > 0)
                <tr>
                    <td class="text-muted">Discount ({{ $sale->discount_percent }}%)</td>
                    <td class="text-end text-danger">-KES {{ number_format($sale->discount_amount, 2) }}</td>
                </tr>
                @endif
                @if($sale->tax_amount > 0)
                <tr>
                    <td class="text-muted">Tax ({{ $sale->tax_percent }}%)</td>
                    <td class="text-end">KES {{ number_format($sale->tax_amount, 2) }}</td>
                </tr>
                @endif
                <tr class="border-top">
                    <td class="fw-bold fs-5">TOTAL</td>
                    <td class="text-end fw-bold fs-5 text-primary">KES {{ number_format($sale->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td class="text-muted">
                        @php $pm = ['cash'=>'💵 Cash','mpesa'=>'📱 M-Pesa','card'=>'💳 Card','credit'=>'📋 Credit']; @endphp
                        {{ $pm[$sale->payment_method] ?? $sale->payment_method }}
                    </td>
                    <td class="text-end">KES {{ number_format($sale->paid_amount, 2) }}</td>
                </tr>
                @if($sale->change_amount > 0)
                <tr>
                    <td class="text-muted">Change</td>
                    <td class="text-end text-success">KES {{ number_format($sale->change_amount, 2) }}</td>
                </tr>
                @endif
                @if($sale->mpesa_reference)
                <tr>
                    <td class="text-muted small">M-Pesa Ref</td>
                    <td class="text-end small">{{ $sale->mpesa_reference }}</td>
                </tr>
                @endif
            </table>

            @if($sale->payment_status === 'credit')
            <div class="alert alert-warning py-2 text-center">
                <i class="bi bi-exclamation-triangle me-1"></i>
                <strong>Credit Sale</strong> — Balance Due: KES {{ number_format($sale->total_amount, 2) }}
            </div>
            @elseif($sale->payment_status === 'partial')
            <div class="alert alert-info py-2 text-center">
                <i class="bi bi-info-circle me-1"></i>
                <strong>Partial Payment</strong> — Outstanding: KES {{ number_format($sale->total_amount - $sale->paid_amount, 2) }}
            </div>
            @endif

            <hr>
            <div class="text-center mt-3">
                <div class="text-muted small">Served by: <strong>{{ $sale->user->name }}</strong></div>
                <div class="text-muted small mt-1">Thank you for your business!</div>
                <div class="text-muted" style="font-size:10px; margin-top:8px;">{{ config('app.name') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection