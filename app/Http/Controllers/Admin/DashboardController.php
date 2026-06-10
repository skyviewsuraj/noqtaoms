<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'    => User::count(),
            'total_products' => Product::count(),
            'total_drivers'  => Driver::count(),
            'total_orders'   => Order::count(),
            'total_revenue'  => Order::where('status', 'delivered')->sum('grand_total'),
        ];

        // Monthly orders for chart (last 12 months)
        $monthlyOrders = Order::select(
                DB::raw('MONTH(order_date) as month'),
                DB::raw('YEAR(order_date) as year'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(grand_total) as revenue')
            )
            ->whereYear('order_date', now()->year)
            ->groupBy('year', 'month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $monthlyData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyData[] = [
                'month'   => date('M', mktime(0, 0, 0, $m, 1)),
                'total'   => $monthlyOrders[$m]->total ?? 0,
                'revenue' => $monthlyOrders[$m]->revenue ?? 0,
            ];
        }

        // Driver-wise orders
        $driverOrders = Driver::withCount('orders')
            ->withSum('orders', 'grand_total')
            ->having('orders_count', '>', 0)
            ->orderByDesc('orders_count')
            ->limit(8)
            ->get();

        // Recent orders
        $recentOrders = Order::with('driver')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'monthlyData', 'driverOrders', 'recentOrders'));
    }
}
