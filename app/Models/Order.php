<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'status',
        'subtotal',
        'discount_amount',
        'shipping_amount',
        'tax_amount',
        'total',
        'coupon_code',
        'coupon_id',
        'shipping_rate_id',
        'shipping_method',
        'ship_first_name',
        'ship_last_name',
        'ship_phone',
        'ship_address_line1',
        'ship_address_line2',
        'ship_city',
        'ship_state',
        'ship_zip',
        'ship_country',
        'payment_method',
        'payment_status',
        'transaction_id',
        'tracking_number',
        'tracking_url',
        'guest_email',
        'guest_name',
        'customer_notes',
        'admin_notes',
        'vehicle_model_id',
        'vehicle_year_id',
    ];

    protected $casts = [
        'subtotal'        => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_amount' => 'decimal:2',
        'tax_amount'      => 'decimal:2',
        'total'           => 'decimal:2',
    ];

    /* ---- Boot: auto-generate order number ---- */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = static::generateOrderNumber();
            }
        });
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'MBP-' . date('Y');
        $last   = static::where('order_number', 'like', $prefix . '%')
                        ->orderByDesc('id')
                        ->value('order_number');
        $seq    = $last ? ((int) substr($last, -5)) + 1 : 1;
        return $prefix . str_pad($seq, 5, '0', STR_PAD_LEFT);
    }

    /* ---- Scopes ---- */
    public function scopeForStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /* ---- Accessors ---- */
    public function getShipFullNameAttribute(): string
    {
        return $this->ship_first_name . ' ' . $this->ship_last_name;
    }

    public function getShipAddressFormattedAttribute(): string
    {
        return implode(', ', array_filter([
            $this->ship_address_line1,
            $this->ship_address_line2,
            $this->ship_city,
            $this->ship_state,
            $this->ship_zip,
            $this->ship_country,
        ]));
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending'    => 'status-pending',
            'processing' => 'status-processing',
            'shipped'    => 'status-shipped',
            'delivered'  => 'status-delivered',
            'cancelled'  => 'status-cancelled',
            'refunded'   => 'status-refunded',
            default      => 'status-pending',
        };
    }

    public function getCustomerEmailAttribute(): string
    {
        return $this->user?->email ?? $this->guest_email ?? '';
    }

    public function getCustomerNameAttribute(): string
    {
        return $this->user?->full_name ?? $this->guest_name ?? 'Guest';
    }

    /* ---- Relationships ---- */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function shippingRate()
    {
        return $this->belongsTo(ShippingRate::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function returnRequests()
    {
        return $this->hasMany(ReturnRequest::class);
    }

    public function vehicleModel()
    {
        return $this->belongsTo(VehicleModel::class);
    }

    public function vehicleYear()
    {
        return $this->belongsTo(VehicleYear::class);
    }
}
