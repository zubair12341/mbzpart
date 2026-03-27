<?php
namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $cart)
    {}

    public function index()
    {
        $items         = $this->cart->hydratedItems();
        $summary       = $this->cart->summary();
        $coupon        = $this->cart->appliedCoupon();
        $shippingRates = $this->cart->availableShippingRates();
        $selectedRate  = $this->cart->appliedShippingRate();

        if (! $selectedRate && $shippingRates->isNotEmpty()) {
            $this->cart->setShippingRate($shippingRates->first()->id);
            $selectedRate = $shippingRates->first();
            $summary      = $this->cart->summary();
        }

        return view('cart.index', compact('items', 'summary', 'coupon', 'shippingRates', 'selectedRate'));
    }

    public function add(Request $request)
    {
        $request->validate(['part_id' => ['required', 'exists:parts,id'], 'quantity' => ['nullable', 'integer', 'min:1', 'max:99']]);
        $ok = $this->cart->add($request->part_id, $request->quantity ?? 1);
        if ($request->expectsJson()) {
            return response()->json(['success' => $ok, 'cart_count' => $this->cart->count(), 'message' => $ok ? 'Part added to cart!' : 'Could not add part.']);
        }
        return back()->with($ok ? 'success' : 'danger', $ok ? 'Part added to cart!' : 'Could not add part.');
    }

    public function update(Request $request)
    {
        $request->validate(['item_id' => ['required', 'string'], 'quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $ok           = $this->cart->update($request->item_id, $request->quantity);
        $summary      = $this->cart->summary();
        $itemSubtotal = '0.00';
        foreach ($this->cart->hydratedItems() as $item) {
            if ($item['key'] === $request->item_id) {$itemSubtotal = number_format($item['subtotal'], 2);
                break;}
        }
        return response()->json(['success' => $ok, 'subtotal' => $itemSubtotal, 'total' => number_format($summary['total'], 2), 'cart_count' => $this->cart->count()]);
    }

    public function remove(Request $request)
    {
        $request->validate(['item_id' => ['required', 'string']]);
        $ok      = $this->cart->remove($request->item_id);
        $summary = $this->cart->summary();
        return response()->json(['success' => $ok, 'total' => number_format($summary['total'], 2), 'subtotal' => number_format($summary['subtotal'], 2), 'cart_count' => $this->cart->count()]);
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => ['required', 'string']]);
        return response()->json($this->cart->applyCoupon($request->code));
    }

    public function removeCoupon()
    {
        $this->cart->removeCoupon();
        return back()->with('success', 'Coupon removed.');
    }

    public function setShipping(Request $request)
    {
        $request->validate(['rate_id' => ['required', 'exists:shipping_rates,id']]);
        $this->cart->setShippingRate($request->rate_id);
        $summary = $this->cart->summary();
        return response()->json(['success' => true, 'shipping' => number_format($summary['shipping'], 2), 'total' => number_format($summary['total'], 2)]);
    }

    public function clear()
    {
        $this->cart->clear();
        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }
}
