<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_amount',
        'max_discount',
        'usage_limit',
        'usage_limit_per_user',
        'used_count',
        'starts_at',
        'expires_at',
        'is_active',
        'description',
    ];

    protected $casts = [
        'value'                 => 'decimal:2',
        'min_order_amount'      => 'decimal:2',
        'max_discount'          => 'decimal:2',
        'starts_at'             => 'datetime',
        'expires_at'            => 'datetime',
        'is_active'             => 'boolean',
        'usage_limit'           => 'integer',
        'usage_limit_per_user'  => 'integer',
        'used_count'            => 'integer',
    ];

    /* ---- Helpers ---- */
    public function isValid(): bool
    {
        if (!$this->is_active) return false;
        if ($this->starts_at  && $this->starts_at->isFuture())  return false;
        if ($this->expires_at && $this->expires_at->isPast())   return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;
        return true;
    }

    public function calculateDiscount(float $orderTotal): float
    {
        if ($this->min_order_amount && $orderTotal < $this->min_order_amount) {
            return 0;
        }

        $discount = $this->type === 'percentage'
            ? $orderTotal * ($this->value / 100)
            : (float) $this->value;

        if ($this->max_discount && $discount > $this->max_discount) {
            $discount = (float) $this->max_discount;
        }

        return min($discount, $orderTotal);
    }

    public function usedByUser(int $userId): int
    {
        return $this->usages()->where('user_id', $userId)->count();
    }

    /* ---- Relationships ---- */
    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
