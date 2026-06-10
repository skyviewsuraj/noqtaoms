<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Models\Driver;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('order.view'), 403);

        if ($request->ajax() && $request->has('draw')) {
            $query = Order::with('driver')
                ->when($request->search['value'] ?? null, fn($q, $s) =>
                    $q->where(fn($q) => $q->where('order_number','like',"%$s%")->orWhere('customer_name','like',"%$s%"))
                )
                ->when($request->status, fn($q, $s) => $q->where('status', $s))
                ->orderByDesc('id');

            $total = $query->count();
            $data  = $query->skip($request->start ?? 0)->take($request->length ?? 10)->get();

            return response()->json([
                'draw'            => intval($request->draw),
                'recordsTotal'    => $total,
                'recordsFiltered' => $total,
                'data'            => $data->map(fn($o) => [
                    'order_number'    => '<strong>' . e($o->order_number) . '</strong>',
                    'customer_name'   => e($o->customer_name),
                    'driver'          => e($o->driver?->name ?? '-'),
                    'grand_total'     => '₹' . number_format($o->grand_total, 2),
                    'order_date'      => $o->order_date->format('d M Y'),
                    'status'          => $o->status_badge,
                    'actions'         => $this->renderActions($o),
                ]),
            ]);
        }

        return view('admin.orders.index');
    }

    public function create()
    {
        abort_unless(auth()->user()->can('order.create'), 403);
        $drivers  = Driver::active()->orderBy('name')->get();
        $products = Product::active()->orderBy('name')->get();
        return view('admin.orders.create', compact('drivers', 'products'));
    }

    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();

        $subtotal = collect($data['products'])->sum(fn($p) => $p['unit_price'] * $p['quantity']);

        $order = Order::create([
            'order_number'    => Order::generateOrderNumber(),
            'order_date'      => $data['order_date'],
            'customer_name'   => $data['customer_name'],
            'customer_mobile' => $data['customer_mobile'],
            'driver_id'       => $data['driver_id'] ?? null,
            'notes'           => $data['notes'] ?? null,
            'subtotal'        => $subtotal,
            'grand_total'     => $subtotal,
            'status'          => 'confirmed',
            'created_by'      => auth()->id(),
            'updated_by'      => auth()->id(),
        ]);

        foreach ($data['products'] as $item) {
            $product = Product::find($item['product_id']);
            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $item['product_id'],
                'product_name' => $product->name,
                'unit_price'   => $item['unit_price'],
                'quantity'     => $item['quantity'],
                'total'        => $item['unit_price'] * $item['quantity'],
            ]);
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order placed successfully. KOT generated.');
    }

    public function show(Order $order)
    {
        abort_unless(auth()->user()->can('order.view'), 403);
        $order->load('items.product', 'driver', 'creator');
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        abort_unless(auth()->user()->can('order.edit'), 403);
        $drivers  = Driver::active()->orderBy('name')->get();
        $products = Product::active()->orderBy('name')->get();
        $order->load('items');
        return view('admin.orders.edit', compact('order', 'drivers', 'products'));
    }

    public function update(StoreOrderRequest $request, Order $order)
    {
        $data = $request->validated();
        $subtotal = collect($data['products'])->sum(fn($p) => $p['unit_price'] * $p['quantity']);

        $order->update([
            'order_date'      => $data['order_date'],
            'customer_name'   => $data['customer_name'],
            'customer_mobile' => $data['customer_mobile'],
            'driver_id'       => $data['driver_id'] ?? null,
            'notes'           => $data['notes'] ?? null,
            'subtotal'        => $subtotal,
            'grand_total'     => $subtotal,
            'updated_by'      => auth()->id(),
        ]);

        $order->items()->delete();
        foreach ($data['products'] as $item) {
            $product = Product::find($item['product_id']);
            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $item['product_id'],
                'product_name' => $product->name,
                'unit_price'   => $item['unit_price'],
                'quantity'     => $item['quantity'],
                'total'        => $item['unit_price'] * $item['quantity'],
            ]);
        }

        return redirect()->route('admin.orders.show', $order)->with('success', 'Order updated.');
    }

    public function destroy(Order $order)
    {
        abort_unless(auth()->user()->can('order.delete'), 403);
        $order->delete();
        return response()->json(['message' => 'Order deleted.']);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,processing,delivered,cancelled']);
        $order->update(['status' => $request->status]);
        return response()->json(['message' => 'Status updated.', 'badge' => $order->status_badge]);
    }

    public function kot(Order $order)
    {
        abort_unless(auth()->user()->can('order.view'), 403);
        $order->load('items', 'driver');
        return view('admin.orders.kot', compact('order'));
    }

    public function kotPdf(Order $order)
    {
        abort_unless(auth()->user()->can('order.view'), 403);
        $order->load('items', 'driver');
        $pdf = Pdf::loadView('admin.orders.kot-pdf', compact('order'))
            ->setPaper([0, 0, 226.77, 600], 'portrait');
        return $pdf->download('KOT-' . $order->order_number . '.pdf');
    }

    private function renderActions(Order $order): string
    {
        $html = '<div class="d-flex gap-1">';
        if (auth()->user()->can('order.view'))
            $html .= '<a href="' . route('admin.orders.show', $order) . '" class="btn btn-sm btn-info" title="View"><i class="bi bi-eye"></i></a>';
        if (auth()->user()->can('order.edit'))
            $html .= '<a href="' . route('admin.orders.edit', $order) . '" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></a>';
        $html .= '<a href="' . route('admin.orders.kot', $order) . '" class="btn btn-sm btn-success" title="KOT" target="_blank"><i class="bi bi-receipt"></i></a>';
        if (auth()->user()->can('order.delete'))
            $html .= '<button class="btn btn-sm btn-danger btn-delete" data-url="' . route('admin.orders.destroy', $order) . '"><i class="bi bi-trash"></i></button>';
        $html .= '</div>';
        return $html;
    }
}
