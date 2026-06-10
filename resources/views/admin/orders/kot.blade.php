<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KOT — {{ $order->order_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', monospace;
            width: 80mm;
            margin: 0 auto;
            padding: 8px;
            font-size: 12px;
            background: #fff;
        }
        .kot-header { text-align: center; margin-bottom: 8px; }
        .kot-header .company-name { font-size: 16px; font-weight: bold; }
        .kot-header .subtitle { font-size: 10px; color: #555; }
        .divider { border: none; border-top: 1px dashed #333; margin: 6px 0; }
        .divider-solid { border: none; border-top: 1px solid #333; margin: 6px 0; }
        .info-row { display: flex; justify-content: space-between; margin: 2px 0; font-size: 11px; }
        .info-row .label { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin: 4px 0; font-size: 11px; }
        table th { text-align: left; font-weight: bold; border-bottom: 1px solid #333; padding: 3px 2px; }
        table td { padding: 3px 2px; vertical-align: top; }
        table tr:last-child td { border-top: 1px dashed #333; }
        .total-row td { font-weight: bold; font-size: 13px; }
        .footer-text { text-align: center; margin-top: 10px; font-size: 10px; }
        .print-actions { text-align: center; padding: 16px; }
        @media print {
            .print-actions { display: none; }
            body { width: 80mm; }
        }
    </style>
</head>
<body>

<div class="kot-header">
    @php $logo = \App\Models\Setting::get('website_logo'); @endphp
    @if($logo)
        <img src="{{ asset('storage/'.$logo) }}" alt="Logo" style="height:48px; margin-bottom:6px"><br>
    @endif
    <div class="company-name">{{ \App\Models\Setting::get('website_name', 'OMS') }}</div>
    <div class="subtitle">Kitchen Order Ticket</div>
    <div class="subtitle">{{ \App\Models\Setting::get('contact_address') }}</div>
</div>

<hr class="divider-solid">

<div class="info-row"><span class="label">Order #:</span><span>{{ $order->order_number }}</span></div>
<div class="info-row"><span class="label">Date:</span><span>{{ $order->order_date->format('d/m/Y') }}</span></div>
<div class="info-row"><span class="label">Time:</span><span>{{ $order->created_at->format('H:i:s') }}</span></div>

<hr class="divider">

<div class="info-row"><span class="label">Customer:</span><span>{{ $order->customer_name }}</span></div>
<div class="info-row"><span class="label">Mobile:</span><span>{{ $order->customer_mobile }}</span></div>
@if($order->driver)
<div class="info-row"><span class="label">Driver:</span><span>{{ $order->driver->name }}</span></div>
@endif

<hr class="divider">

<table>
    <thead>
        <tr>
            <th>Item</th>
            <th style="text-align:center">Qty</th>
            <th style="text-align:right">Price</th>
            <th style="text-align:right">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
        <tr>
            <td>{{ $item->product_name }}</td>
            <td style="text-align:center">{{ $item->quantity }}</td>
            <td style="text-align:right">{{ number_format($item->unit_price, 2) }}</td>
            <td style="text-align:right">{{ number_format($item->total, 2) }}</td>
        </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="3">GRAND TOTAL</td>
            <td style="text-align:right">₹{{ number_format($order->grand_total, 2) }}</td>
        </tr>
    </tbody>
</table>

@if($order->notes)
<hr class="divider">
<div style="font-size:10px"><strong>Notes:</strong> {{ $order->notes }}</div>
@endif

<hr class="divider">
<div class="footer-text">
    Thank you for your order!<br>
    {{ \App\Models\Setting::get('contact_mobile') }}
</div>

<div class="print-actions" style="width:100%">
    <div style="display:flex;gap:8px;justify-content:center;margin-top:16px">
        <button onclick="window.print()" style="padding:8px 20px;background:#4e73df;color:#fff;border:none;border-radius:6px;cursor:pointer;font-size:14px">
            🖨 Print KOT
        </button>
        <a href="{{ route('admin.orders.kot-pdf', $order) }}"
           style="padding:8px 20px;background:#e74a3b;color:#fff;border:none;border-radius:6px;text-decoration:none;font-size:14px">
            📄 Download PDF
        </a>
        <a href="{{ route('admin.orders.show', $order) }}"
           style="padding:8px 20px;background:#858796;color:#fff;border:none;border-radius:6px;text-decoration:none;font-size:14px">
            ← Back
        </a>
    </div>
</div>

</body>
</html>
