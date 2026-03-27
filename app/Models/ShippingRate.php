<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingRate extends Model
{
    protected $fillable = [
        'name',
        'type',
        'rate',
        'min_order_amount',
        'min_weight',
        'max_weight',
        'min_order_total',
        'max_order_total',
        'estimated_days',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'rate'            => 'decimal:2',
        'min_order_amount'=> 'decimal:2',
        'is_active'       => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Calculate the shipping cost for a given order total and weight.
     */
    public function calculateRate(float $orderTotal, float $weight = 0): float
    {
        if ($this->type === 'free') return 0;

        if ($this->type === 'order_total') {
            if ($this->min_order_total && $orderTotal < $this->min_order_total) return -1; // not applicable
            if ($this->max_order_total && $orderTotal > $this->max_order_total) return -1;
        }

        if ($this->type === 'weight') {
            if ($this->min_weight && $weight < $this->min_weight) return -1;
            if ($this->max_weight && $weight > $this->max_weight) return -1;
        }

        return (float) $this->rate;
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
