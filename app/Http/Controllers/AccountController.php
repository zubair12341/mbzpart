<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ReturnRequest;
use App\Models\UserAddress;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function dashboard()
    {
        $user          = auth()->user();
        $recentOrders  = $user->orders()->with('items')->latest()->take(5)->get();
        $wishlistCount = $user->wishlists()->count();
        $orderCount    = $user->orders()->count();
        $totalSpent    = $user->orders()->where('payment_status', 'paid')->sum('total');
        return view('account.dashboard', compact('user', 'recentOrders', 'wishlistCount', 'orderCount', 'totalSpent'));
    }

    public function profile()
    {
        $user      = auth()->user();
        $addresses = $user->addresses()->get();
        return view('account.profile', compact('user', 'addresses'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['required', 'string', 'max:100'],
            'phone'      => ['nullable', 'string', 'max:30'],
            'email'      => ['required', 'email', 'unique:users,email,' . $user->id],
        ]);
        $user->update($request->only('first_name', 'last_name', 'phone', 'email'));
        return back()->with('success', 'Profile updated successfully.');
    }

    public function changePassword()
    {
        return view('account.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);
        if (! Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }
        auth()->user()->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password changed successfully.');
    }

    public function orders()
    {
        $orders = auth()->user()->orders()->with('items')->latest()->paginate(10);
        return view('account.orders', compact('orders'));
    }

    public function orderDetail(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items', 'statusHistories', 'shippingRate']);
        return view('account.order-detail', compact('order'));
    }

    public function reorder(Order $order, CartService $cart)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        foreach ($order->items as $item) {
            if ($item->part_id) {
                $cart->add($item->part_id, $item->quantity);
            }

        }
        return redirect()->route('cart.index')->with('success', 'Items added to your cart.');
    }

    public function wishlist()
    {
        $items = auth()->user()->wishlistParts()->with('images', 'category')->paginate(12);
        return view('account.wishlist', compact('items'));
    }

    public function saveAddress(Request $request)
    {
        $request->validate([
            'label'         => ['nullable', 'string', 'max:50'],
            'first_name'    => ['required', 'string', 'max:100'],
            'last_name'     => ['required', 'string', 'max:100'],
            'phone'         => ['nullable', 'string', 'max:30'],
            'address_line1' => ['required', 'string', 'max:255'],
            'city'          => ['required', 'string', 'max:100'],
            'zip_code'      => ['required', 'string', 'max:20'],
            'country'       => ['required', 'string', 'max:100'],
        ]);

        $data            = $request->only('label', 'first_name', 'last_name', 'phone', 'address_line1', 'address_line2', 'city', 'state', 'zip_code', 'country');
        $data['user_id'] = auth()->id();

        if ($request->boolean('is_default')) {
            UserAddress::where('user_id', auth()->id())->update(['is_default' => false]);
            $data['is_default'] = true;
        }

        if ($request->address_id) {
            UserAddress::where('id', $request->address_id)->where('user_id', auth()->id())->update($data);
        } else {
            UserAddress::create($data);
        }

        return back()->with('success', 'Address saved.');
    }

    public function returnForm(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items');
        return view('account.return-form', compact('order'));
    }

    public function submitReturn(Request $request)
    {
        $request->validate([
            'order_id'      => ['required', 'exists:orders,id'],
            'order_item_id' => ['nullable', 'exists:order_items,id'],
            'reason'        => ['required', 'in:wrong_part,defective,not_as_described,no_longer_needed,other'],
            'description'   => ['nullable', 'string', 'max:1000'],
        ]);

        $order = Order::findOrFail($request->order_id);
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        ReturnRequest::create([
            'order_id'      => $request->order_id,
            'order_item_id' => $request->order_item_id,
            'user_id'       => auth()->id(),
            'reason'        => $request->reason,
            'description'   => $request->description,
            'status'        => 'pending',
        ]);

        return redirect()->route('account.orders')->with('success', 'Return request submitted. We\'ll respond within 1-2 business days.');
    }
}
