<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrdersExport;

class ReportController extends Controller
{
    public function driverOrders(Request $request)
    {
        abort_unless(auth()->user()->can('report.view'), 403);

        $drivers = Driver::orderBy('name')->get();
        $orders  = collect();
        $summary = ['total_orders' => 0, 'total_amount' => 0];

        if ($request->filled('driver_id') || $request->filled('start_date')) {
            $query = Order::with('driver', 'items')
                ->when($request->driver_id, fn($q, $d) => $q->where('driver_id', $d))
                ->when($request->start_date, fn($q, $s) => $q->whereDate('order_date', '>=', $s))
                ->when($request->end_date, fn($q, $e) => $q->whereDate('order_date', '<=', $e))
                ->orderByDesc('order_date');

            $orders = $query->get();
            $summary = [
                'total_orders' => $orders->count(),
                'total_amount' => $orders->sum('grand_total'),
            ];
        }

        return view('admin.reports.driver-orders', compact('drivers', 'orders', 'summary'));
    }

    public function exportExcel(Request $request)
    {
        abort_unless(auth()->user()->can('report.export'), 403);
        return Excel::download(new OrdersExport($request->all()), 'orders-report-' . now()->format('Ymd') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        abort_unless(auth()->user()->can('report.export'), 403);

        $query = Order::with('driver', 'items')
            ->when($request->driver_id, fn($q, $d) => $q->where('driver_id', $d))
            ->when($request->start_date, fn($q, $s) => $q->whereDate('order_date', '>=', $s))
            ->when($request->end_date, fn($q, $e) => $q->whereDate('order_date', '<=', $e))
            ->orderByDesc('order_date');

        $orders  = $query->get();
        $summary = ['total_orders' => $orders->count(), 'total_amount' => $orders->sum('grand_total')];
        $filters = $request->all();

        $pdf = Pdf::loadView('admin.reports.pdf', compact('orders', 'summary', 'filters'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('orders-report-' . now()->format('Ymd') . '.pdf');
    }

    public function exportCsv(Request $request)
    {
        abort_unless(auth()->user()->can('report.export'), 403);

        $query = Order::with('driver')
            ->when($request->driver_id, fn($q, $d) => $q->where('driver_id', $d))
            ->when($request->start_date, fn($q, $s) => $q->whereDate('order_date', '>=', $s))
            ->when($request->end_date, fn($q, $e) => $q->whereDate('order_date', '<=', $e))
            ->orderByDesc('order_date')
            ->get();

        $filename = 'orders-report-' . now()->format('Ymd') . '.csv';
        $headers  = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=\"$filename\""];

        $callback = function () use ($query) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Order Number','Customer Name','Driver','Items Count','Total Amount','Order Date','Status']);
            foreach ($query as $order) {
                fputcsv($file, [
                    $order->order_number, $order->customer_name,
                    $order->driver?->name ?? '-', $order->items->count(),
                    $order->grand_total, $order->order_date->format('d/m/Y'), $order->status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
