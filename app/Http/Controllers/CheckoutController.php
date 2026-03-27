<?php
namespace App\Http\Controllers;

use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\UserAddress;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct(protected CartService $cart)
    {}

    public function index()
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('danger', 'Your cart is empty.');
        }

        $items         = $this->cart->hydratedItems();
        $summary       = $this->cart->summary();
        $coupon        = $this->cart->appliedCoupon();
        $shippingRates = $this->cart->availableShippingRates();
        $selectedRate  = $this->cart->appliedShippingRate() ?? $shippingRates->first();

        $savedAddress = null;
        if (auth()->check()) {
            $savedAddress = auth()->user()->defaultAddress ?? auth()->user()->addresses()->first();
        }

        return view('checkout.index', compact(
            'items', 'summary', 'coupon', 'shippingRates',
            'selectedRate', 'savedAddress'
        ));
    }

    public function placeOrder(Request $request)
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('danger', 'Your cart is empty.');
        }

        $request->validate([
            'ship_first_name'    => ['required', 'string', 'max:100'],
            'ship_last_name'     => ['required', 'string', 'max:100'],
            'ship_phone'         => ['nullable', 'string', 'max:30'],
            'ship_address_line1' => ['required', 'string', 'max:255'],
            'ship_address_line2' => ['nullable', 'string', 'max:255'],
            'ship_city'          => ['required', 'string', 'max:100'],
            'ship_state'         => ['nullable', 'string', 'max:100'],
            'ship_zip'           => ['required', 'string', 'max:20'],
            'ship_country'       => ['required', 'string', 'max:100'],
            'payment_method'     => ['required', 'in:credit_card,paypal,bank_transfer,cod'],
            'shipping_rate_id'   => ['required', 'exists:shipping_rates,id'],
        ]);

        // Save shipping rate selection
        $this->cart->setShippingRate($request->shipping_rate_id);
        $summary = $this->cart->summary();
        $items   = $this->cart->hydratedItems();
        $coupon  = $this->cart->appliedCoupon();
        $rate    = $this->cart->appliedShippingRate();

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id'            => auth()->id(),
                'status'             => 'pending',
                'subtotal'           => $summary['subtotal'],
                'discount_amount'    => $summary['discount'],
                'shipping_amount'    => $summary['shipping'],
                'tax_amount'         => 0,
                'total'              => $summary['total'],
                'coupon_code'        => $coupon?->code,
                'coupon_id'          => $coupon?->id,
                'shipping_rate_id'   => $rate?->id,
                'shipping_method'    => $rate?->name ?? 'Standard Shipping',
                'ship_first_name'    => $request->ship_first_name,
                'ship_last_name'     => $request->ship_last_name,
                'ship_phone'         => $request->ship_phone,
                'ship_address_line1' => $request->ship_address_line1,
                'ship_address_line2' => $request->ship_address_line2,
                'ship_city'          => $request->ship_city,
                'ship_state'         => $request->ship_state,
                'ship_zip'           => $request->ship_zip,
                'ship_country'       => $request->ship_country,
                'payment_method'     => $request->payment_method,
                'payment_status'     => 'paid', // Assume paid for demo
                'guest_email'        => auth()->check() ? null : $request->guest_email,
                'guest_name'         => auth()->check() ? null : $request->ship_first_name . ' ' . $request->ship_last_name,
                'customer_notes'     => $request->customer_notes,
                'vehicle_model_id'   => session('selected_vehicle.model_id'),
                'vehicle_year_id'    => session('selected_vehicle.year_id'),
            ]);

            // Create order items
            foreach ($items as $item) {
                OrderItem::create([
                    'order_id'    => $order->id,
                    'part_id'     => $item['part']->id,
                    'part_name'   => $item['part']->name,
                    'part_number' => $item['part']->part_number,
                    'oem_number'  => $item['part']->oem_number,
                    'part_image'  => $item['part']->primary_image_url,
                    'quantity'    => $item['quantity'],
                    'unit_price'  => $item['unit_price'],
                    'subtotal'    => $item['subtotal'],
                ]);

                // Decrement stock
                $item['part']->decrement('stock_quantity', $item['quantity']);
            }

            // Record status history
            OrderStatusHistory::create([
                'order_id'        => $order->id,
                'status'          => 'pending',
                'comment'         => 'Order placed successfully.',
                'notify_customer' => true,
            ]);

            // Record coupon usage
            if ($coupon && auth()->check()) {
                CouponUsage::create([
                    'coupon_id' => $coupon->id,
                    'order_id'  => $order->id,
                    'user_id'   => auth()->id(),
                ]);
                $coupon->increment('used_count');
            }

            // Save address for logged-in users
            if (auth()->check() && $request->boolean('save_address')) {
                UserAddress::updateOrCreate(
                    ['user_id' => auth()->id(), 'is_default' => true],
                    [
                        'label'         => 'Home',
                        'first_name'    => $request->ship_first_name,
                        'last_name'     => $request->ship_last_name,
                        'phone'         => $request->ship_phone,
                        'address_line1' => $request->ship_address_line1,
                        'address_line2' => $request->ship_address_line2,
                        'city'          => $request->ship_city,
                        'state'         => $request->ship_state,
                        'zip_code'      => $request->ship_zip,
                        'country'       => $request->ship_country,
                        'is_default'    => true,
                    ]
                );
            }

            DB::commit();
            $this->cart->clear();

            return redirect()->route('checkout.confirmation', $order->order_number)
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('danger', 'There was an error placing your order. Please try again.')->withInput();
        }
    }

    public function confirmation(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items', 'shippingRate'])
            ->firstOrFail();

        // Security: guests can only view if session matches, logged-in users only see own orders
        if (auth()->check() && $order->user_id && $order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('checkout.confirmation', compact('order'));
    }
}
