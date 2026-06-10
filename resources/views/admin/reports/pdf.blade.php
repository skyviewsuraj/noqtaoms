<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; }
        .header { background: #4e73df; color: #fff; padding: 16px 20px; margin-bottom: 16px; }
        .header h1 { font-size: 18px; margin-bottom: 4px; }
        .header p  { font-size: 10px; opacity: .85; }
        .filters   { background: #f8f9fc; border: 1px solid #e3e6f0; padding: 8px 12px; margin-bottom: 12px; font-size: 10px; }
        .summary   { display: flex; gap: 12px; margin-bottom: 12px; }
        .summary-card { flex: 1; background: #fff; border: 1px solid #e3e6f0; padding: 8px 12px; border-radius: 4px; text-align: center; }
        .summary-card .val { font-size: 16px; font-weight: bold; color: #4e73df; }
        .summary-card .lbl { font-size: 9px; color: #888; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        thead tr { background: #4e73df; color: #fff; }
        th { padding: 7px 8px; text-align: left; }
        td { padding: 6px 8px; border-bottom: 1px solid #e3e6f0; }
        tr:nth-child(even) td { background: #f8f9fc; }
        tfoot tr td { background: #eaf0fb; font-weight: bold; border-top: 2px solid #4e73df; }
        .badge-pending    { background: #f6c23e; color: #333; padding: 2px 6px; border-radius: 3px; }
        .badge-confirmed  { background: #36b9cc; color: #fff; padding: 2px 6px; border-radius: 3px; }
        .badge-delivered  { background: #1cc88a; color: #fff; padding: 2px 6px; border-radius: 3px; }
        .badge-cancelled  { background: #e74a3b; color: #fff; padding: 2px 6px; border-radius: 3px; }
        .badge-processing { background: #4e73df; color: #fff; padding: 2px 6px; border-radius: 3px; }
        .footer { margin-top: 16px; text-align: center; font-size: 9px; color: #888; border-top: 1px solid #e3e6f0; padding-top: 8px; }
    </style>
</head>
<body>

<div class="header">
    <h1>Driver-wise Orders Report</h1>
    <p>Generated on {{ now()->format('d M Y, H:i') }} &nbsp;|&nbsp; {{ \App\Models\Setting::get('website_name', 'OMS') }}</p>
</div>

@if(!empty($filters['start_date']) || !empty($filters['driver_id']))
<div class="filters">
    <strong>Filters Applied:</strong>
    @if(!empty($filters['driver_id']))
        Driver: {{ \App\Models\Driver::find($filters['driver_id'])?->name ?? $filters['driver_id'] }} &nbsp;|&nbsp;
    @endif
    @if(!empty($filters['start_date'])) Start: {{ $filters['start_date'] }} @endif
    @if(!empty($filters['end_date']))   &nbsp;|&nbsp; End: {{ $filters['end_date'] }} @endif
</div>
@endif

<table style="width:50%;margin-bottom:12px;font-size:10px">
    <tr>
        <td style="padding:4px 8px;background:#eaf0fb;font-weight:bold">Total Orders</td>
        <td style="padding:4px 8px;background:#eaf0fb;font-weight:bold;color:#4e73df">{{ $summary['total_orders'] }}</td>
        <td style="padding:4px 8px;background:#e9f7ef;font-weight:bold">Total Amount</td>
        <td style="padding:4px 8px;background:#e9f7ef;font-weight:bold;color:#1cc88a">&#8377;{{ number_format($summary['total_amount'], 2) }}</td>
    </tr>
</table>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Order Number</th>
            <th>Customer Name</th>
            <th>Driver</th>
            <th>Items</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $i => $order)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td><strong>{{ $order->order_number }}</strong></td>
            <td>{{ $order->customer_name }}</td>
            <td>{{ $order->driver?->name ?? '—' }}</td>
            <td>{{ $order->items->count() }}</td>
            <td><strong>&#8377;{{ number_format($order->grand_total, 2) }}</strong></td>
            <td>{{ $order->order_date->format('d/m/Y') }}</td>
            <td><span class="badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4">Summary</td>
            <td>{{ $orders->sum(fn($o) => $o->items->count()) }}</td>
            <td>&#8377;{{ number_format($summary['total_amount'], 2) }}</td>
            <td colspan="2"></td>
        </tr>
    </tfoot>
</table>

<div class="footer">
    {{ \App\Models\Setting::get('website_name', 'OMS') }} &nbsp;|&nbsp;
    {{ \App\Models\Setting::get('contact_email') }} &nbsp;|&nbsp;
    {{ \App\Models\Setting::get('contact_mobile') }}
</div>

</body>
</html>
