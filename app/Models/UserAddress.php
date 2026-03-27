<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    protected $fillable = [
        'user_id',
        'label',
        'first_name',
        'last_name',
        'phone',
        'address_line1',
        'address_line2',
        'city',
        'state',
        'zip_code',
        'country',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    /* ---- Accessors ---- */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getFormattedAttribute(): string
    {
        $parts = array_filter([
            $this->address_line1,
            $this->address_line2,
            $this->city . ($this->state ? ', ' . $this->state : ''),
            $this->zip_code,
            $this->country,
        ]);
        return implode(', ', $parts);
    }

    /* ---- Relationships ---- */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
