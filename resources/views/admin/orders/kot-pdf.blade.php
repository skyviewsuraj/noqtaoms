<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; width: 200px; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #333; margin: 4px 0; }
        .row { display: flex; justify-content: space-between; margin: 1px 0; }
        table { width: 100%; border-collapse: collapse; font-size: 9px; }
        th { border-bottom: 1px solid #333; padding: 2px; }
        td { padding: 2px; }
        .grand { border-top: 1px solid #333; font-weight: bold; font-size: 11px; }
    </style>
</head>
<body>
<div class="center bold" style="font-size:13px">{{ \App\Models\Setting::get('website_name', 'OMS') }}</div>
<div class="center">Kitchen Order Ticket</div>
<div class="center" style="font-size:8px">{{ \App\Models\Setting::get('contact_address') }}</div>

<div class="divider"></div>
<div class="row"><span class="bold">Order #:</span><span>{{ $order->order_number }}</span></div>
<div class="row"><span class="bold">Date:</span><span>{{ $order->order_date->format('d/m/Y') }}</span></div>
<div class="row"><span class="bold">Customer:</span><span>{{ $order->customer_name }}</span></div>
@if($order->driver)<div class="row"><span class="bold">Driver:</span><span>{{ $order->driver->name }}</span></div>@endif
<div class="divider"></div>

<table>
    <tr>
        <th style="text-align:left">Item</th>
        <th style="text-align:center">Qty</th>
        <th style="text-align:right">Total</th>
    </tr>
    @foreach($order->items as $item)
    <tr>
        <td>{{ $item->product_name }}</td>
        <td style="text-align:center">{{ $item->quantity }}</td>
        <td style="text-align:right">{{ number_format($item->total, 2) }}</td>
    </tr>
    @endforeach
    <tr class="grand">
        <td colspan="2">TOTAL</td>
        <td style="text-align:right">&#8377;{{ number_format($order->grand_total, 2) }}</td>
    </tr>
</table>
<div class="divider"></div>
<div class="center" style="font-size:8px">Thank you! • {{ \App\Models\Setting::get('contact_mobile') }}</div>
</body>
</html>
