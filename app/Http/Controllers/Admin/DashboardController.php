<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Part;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders'    => Order::count(),
            'total_revenue'   => Order::where('payment_status', 'paid')->sum('total'),
            'total_parts'     => Part::count(),
            'total_customers' => User::count(),
            'pending_orders'  => Order::where('status', 'pending')->count(),
            'low_stock_parts' => Part::whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count(),
            'new_messages'    => ContactMessage::where('is_read', false)->count(),
        ];

        $recentOrders = Order::with('user')
            ->latest()
            ->take(10)
            ->get();

        $lowStockParts = Part::with('category')
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->where('stock_quantity', '>', 0)
            ->orderBy('stock_quantity')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockParts'));
    }

    public function chartData()
    {
        // Returns last 30 days sales data for Chart.js
        $data = [];
        for ($i = 29; $i >= 0; $i--) {
            $date    = now()->subDays($i)->toDateString();
            $revenue = Order::where('payment_status', 'paid')
                ->whereDate('created_at', $date)
                ->sum('total');
            $orders = Order::whereDate('created_at', $date)->count();
            $data[] = [
                'date'    => $date,
                'revenue' => round($revenue, 2),
                'orders'  => $orders,
            ];
        }
        return response()->json($data);
    }
}
