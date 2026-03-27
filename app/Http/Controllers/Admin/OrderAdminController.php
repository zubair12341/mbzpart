<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where('order_number', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items', 'user', 'statusHistories', 'shippingRate']);
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {return redirect()->route('admin.orders.show', $order)->with('success', 'Order updated.');}

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => ['required']]);
        $order->update(['status' => $request->status]);
        OrderStatusHistory::create([
            'order_id'        => $order->id,
            'status'          => $request->status,
            'comment'         => $request->comment ?? 'Status updated by admin.',
            'notify_customer' => $request->boolean('notify'),
            'admin_id'        => auth('admin')->id(),
        ]);
        return response()->json([
            'success'    => true,
            'message'    => 'Status updated.',
            'badge_html' => '<span class="status-badge ' . $order->status_badge_class . '">' . ucfirst($request->status) . '</span>',
        ]);
    }

    public function invoice(Order $order)
    {return view('admin.orders.invoice', compact('order'));}
    public function packingSlip(Order $order)
    {return view('admin.orders.packing-slip', compact('order'));}
}
