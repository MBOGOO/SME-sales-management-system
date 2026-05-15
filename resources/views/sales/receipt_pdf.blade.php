<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt</title>

    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
            color:#333;
        }

        .header{
            text-align:center;
            margin-bottom:20px;
        }

        .header h2{
            margin:0;
        }

        .info{
            margin-bottom:15px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        table th,
        table td{
            border:1px solid #ddd;
            padding:8px;
        }

        table th{
            background:#f5f5f5;
        }

        .text-end{
            text-align:right;
        }

        .totals{
            margin-top:15px;
            width:100%;
        }

        .totals td{
            padding:5px;
        }

        .footer{
            text-align:center;
            margin-top:30px;
            font-size:11px;
            color:#777;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>SMARTCART POS</h2>
        <p>Sales Receipt</p>
    </div>

    <div class="info">
        <strong>Invoice:</strong> {{ $sale->invoice_number }} <br>
        <strong>Date:</strong> {{ $sale->created_at->format('d M Y H:i') }} <br>

        @if($sale->customer)
            <strong>Customer:</strong> {{ $sale->customer->name }} <br>
        @endif

        <strong>Cashier:</strong> {{ $sale->user->name ?? 'System' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Price</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>

        <tbody>
            @foreach($sale->items as $item)
            <tr>
                <td>{{ $item->product->name ?? 'Deleted Product' }}</td>
                <td class="text-end">{{ $item->quantity }}</td>
                <td class="text-end">
                    KES {{ number_format($item->unit_price, 2) }}
                </td>
                <td class="text-end">
                    KES {{ number_format($item->total, 2) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">

        <tr>
            <td><strong>Subtotal</strong></td>
            <td class="text-end">
                KES {{ number_format($sale->subtotal, 2) }}
            </td>
        </tr>

        <tr>
            <td><strong>Discount</strong></td>
            <td class="text-end">
                KES {{ number_format($sale->discount_amount, 2) }}
            </td>
        </tr>

        <tr>
            <td><strong>Total</strong></td>
            <td class="text-end">
                <strong>
                    KES {{ number_format($sale->total_amount, 2) }}
                </strong>
            </td>
        </tr>

        <tr>
            <td><strong>Paid</strong></td>
            <td class="text-end">
                KES {{ number_format($sale->paid_amount, 2) }}
            </td>
        </tr>

        <tr>
            <td><strong>Change</strong></td>
            <td class="text-end">
                KES {{ number_format($sale->change_amount, 2) }}
            </td>
        </tr>

    </table>

    <div class="footer">
        Thank you for shopping with us.
    </div>

</body>
</html>