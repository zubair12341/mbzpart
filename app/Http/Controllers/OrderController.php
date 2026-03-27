<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function trackForm()
    {
        return view('order.track', ['order' => null, 'searched' => false]);
    }

    public function track(Request $request)
    {
        $request->validate([
            'order_number' => ['required', 'string'],
            'email'        => ['required', 'email'],
        ]);

        $order = Order::where('order_number', strtoupper($request->order_number))
            ->where(function ($q) use ($request) {
                $q->whereHas('user', fn($u) => $u->where('email', $request->email))
                    ->orWhere('guest_email', $request->email);
            })
            ->with(['items', 'statusHistories'])
            ->first();

        return view('order.track', ['order' => $order, 'searched' => true]);
    }
}
