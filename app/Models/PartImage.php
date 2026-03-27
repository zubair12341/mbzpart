<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartImage extends Model
{
    protected $fillable = [
        'part_id',
        'image_path',
        'is_primary',
        'sort_order',
    ];

    protected $casts = ['is_primary' => 'boolean'];

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->image_path);
    }

    public function part()
    {
        return $this->belongsTo(Part::class);
    }
}
