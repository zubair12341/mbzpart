<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnRequest extends Model
{
    protected $fillable = [
        'return_number',
        'order_id',
        'user_id',
        'order_item_id',
        'reason',
        'description',
        'status',
        'admin_notes',
        'refund_amount',
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->return_number)) {
                $prefix = 'RET-' . date('Y');
                $last   = static::where('return_number', 'like', $prefix . '%')
                                ->orderByDesc('id')->value('return_number');
                $seq    = $last ? ((int) substr($last, -5)) + 1 : 1;
                $model->return_number = $prefix . str_pad($seq, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending'  => 'status-pending',
            'approved' => 'status-processing',
            'rejected' => 'status-cancelled',
            'received' => 'status-shipped',
            'refunded' => 'status-refunded',
            default    => 'status-pending',
        };
    }

    public function order()       { return $this->belongsTo(Order::class); }
    public function user()        { return $this->belongsTo(User::class); }
    public function orderItem()   { return $this->belongsTo(OrderItem::class); }
}
