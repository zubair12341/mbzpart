<?php
namespace App\Services;

use App\Models\Coupon;
use App\Models\Part;
use App\Models\ShippingRate;
use Illuminate\Support\Collection;

class CartService
{
    const SESSION_KEY = 'cart';

    /* ── Read ────────────────────────────────────────────────── */

    public function items(): array
    {
        return session(self::SESSION_KEY, []);
    }

    public function count(): int
    {
        return array_sum(array_column($this->items(), 'quantity'));
    }

    public function isEmpty(): bool
    {
        return empty($this->items());
    }

    /**
     * Return cart items hydrated with live Part models.
     */
    public function hydratedItems(): Collection
    {
        $raw     = $this->items();
        $partIds = array_column($raw, 'part_id');
        $parts   = Part::with('images')
            ->whereIn('id', $partIds)
            ->get()
            ->keyBy('id');

        $hydrated = collect();
        foreach ($raw as $key => $item) {
            $part = $parts->get($item['part_id']);
            if (! $part) {
                continue;
            }

            $unitPrice = (float) ($part->sale_price ?? $part->price);
            $hydrated->push([
                'key'        => $key,
                'part'       => $part,
                'quantity'   => $item['quantity'],
                'unit_price' => $unitPrice,
                'subtotal'   => round($unitPrice * $item['quantity'], 2),
            ]);
        }
        return $hydrated;
    }

    /* ── Totals ──────────────────────────────────────────────── */

    public function subtotal(): float
    {
        return round(
            $this->hydratedItems()->sum('subtotal'),
            2
        );
    }

    public function discountAmount(): float
    {
        $coupon = $this->appliedCoupon();
        if (! $coupon) {
            return 0;
        }

        return round($coupon->calculateDiscount($this->subtotal()), 2);
    }

    public function shippingAmount(): float
    {
        $rate = $this->appliedShippingRate();
        if (! $rate) {
            return 0;
        }

        return round($rate->rate, 2);
    }

    public function total(): float
    {
        return round(
            $this->subtotal() - $this->discountAmount() + $this->shippingAmount(),
            2
        );
    }

    public function summary(): array
    {
        $subtotal = $this->subtotal();
        $discount = $this->discountAmount();
        $shipping = $this->shippingAmount();
        $total    = round($subtotal - $discount + $shipping, 2);

        return compact('subtotal', 'discount', 'shipping', 'total');
    }

    /* ── Mutations ───────────────────────────────────────────── */

    public function add(int $partId, int $quantity = 1): bool
    {
        $part = Part::find($partId);
        if (! $part || ! $part->is_active) {
            return false;
        }

        $qty  = max(1, min($quantity, $part->stock_quantity));
        $cart = $this->items();

        // Check if part already in cart
        $key = 'part_' . $partId;
        if (isset($cart[$key])) {
            $newQty                 = min($cart[$key]['quantity'] + $qty, $part->stock_quantity);
            $cart[$key]['quantity'] = $newQty;
        } else {
            $cart[$key] = [
                'part_id'  => $partId,
                'quantity' => $qty,
            ];
        }

        session([self::SESSION_KEY => $cart]);
        $this->refreshCartCount();
        return true;
    }

    public function update(string $key, int $quantity): bool
    {
        $cart = $this->items();
        if (! isset($cart[$key])) {
            return false;
        }

        $part = Part::find($cart[$key]['part_id']);
        if (! $part) {
            return false;
        }

        $qty                    = max(1, min($quantity, $part->stock_quantity));
        $cart[$key]['quantity'] = $qty;
        session([self::SESSION_KEY => $cart]);
        $this->refreshCartCount();
        return true;
    }

    public function remove(string $key): bool
    {
        $cart = $this->items();
        if (! isset($cart[$key])) {
            return false;
        }

        unset($cart[$key]);
        session([self::SESSION_KEY => $cart]);
        $this->refreshCartCount();
        return true;
    }

    public function clear(): void
    {
        session()->forget([self::SESSION_KEY, 'coupon_code', 'shipping_rate_id']);
        session(['cart_count' => 0]);
    }

    /* ── Coupon ──────────────────────────────────────────────── */

    public function applyCoupon(string $code): array
    {
        $coupon = Coupon::where('code', strtoupper($code))->first();

        if (! $coupon || ! $coupon->isValid()) {
            return ['success' => false, 'message' => 'Invalid or expired coupon code.'];
        }

        $subtotal = $this->subtotal();
        if ($coupon->min_order_amount && $subtotal < $coupon->min_order_amount) {
            return [
                'success' => false,
                'message' => 'Minimum order amount of $' . number_format($coupon->min_order_amount, 2) . ' required.',
            ];
        }

        // Check per-user usage
        if (auth()->check() && $coupon->usage_limit_per_user) {
            $used = $coupon->usedByUser(auth()->id());
            if ($used >= $coupon->usage_limit_per_user) {
                return ['success' => false, 'message' => 'You have already used this coupon.'];
            }
        }

        session(['coupon_code' => strtoupper($code)]);

        $discount = $coupon->calculateDiscount($subtotal);
        return [
            'success'  => true,
            'discount' => '$' . number_format($discount, 2) . ' off',
            'coupon'   => $coupon,
        ];
    }

    public function removeCoupon(): void
    {
        session()->forget('coupon_code');
    }

    public function appliedCoupon(): ?Coupon
    {
        $code = session('coupon_code');
        if (! $code) {
            return null;
        }

        return Coupon::where('code', $code)->first();
    }

    /* ── Shipping ────────────────────────────────────────────── */

    public function setShippingRate(int $rateId): void
    {
        session(['shipping_rate_id' => $rateId]);
    }

    public function appliedShippingRate(): ?ShippingRate
    {
        $id = session('shipping_rate_id');
        if (! $id) {
            return null;
        }

        return ShippingRate::find($id);
    }

    public function availableShippingRates(): Collection
    {
        $subtotal = $this->subtotal();
        return ShippingRate::active()->get()->filter(function ($rate) use ($subtotal) {
            if ($rate->type === 'free' && $rate->min_order_total && $subtotal < $rate->min_order_total) {
                return false;
            }
            return true;
        })->values();
    }

    /* ── Helpers ─────────────────────────────────────────────── */

    private function refreshCartCount(): void
    {
        session(['cart_count' => $this->count()]);
    }

    public function mergeGuestCart(array $guestCart): void
    {
        foreach ($guestCart as $key => $item) {
            $this->add($item['part_id'], $item['quantity']);
        }
    }
}
