<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function query()
    {
        return Order::with('driver', 'items')
            ->when($this->filters['driver_id'] ?? null, fn($q, $d) => $q->where('driver_id', $d))
            ->when($this->filters['start_date'] ?? null, fn($q, $s) => $q->whereDate('order_date', '>=', $s))
            ->when($this->filters['end_date'] ?? null, fn($q, $e) => $q->whereDate('order_date', '<=', $e))
            ->orderByDesc('order_date');
    }

    public function headings(): array
    {
        return [
            '#', 'Order Number', 'Customer Name', 'Customer Mobile',
            'Driver', 'Items Count', 'Grand Total', 'Status', 'Order Date',
        ];
    }

    public function map($order): array
    {
        static $index = 0;
        $index++;
        return [
            $index,
            $order->order_number,
            $order->customer_name,
            $order->customer_mobile,
            $order->driver?->name ?? '-',
            $order->items->count(),
            '₹' . number_format($order->grand_total, 2),
            ucfirst($order->status),
            $order->order_date->format('d/m/Y'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4e73df']]],
        ];
    }

    public function title(): string
    {
        return 'Orders Report';
    }
}
