<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VehicleMake extends Model
{
    protected $fillable = ['name', 'slug', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    /* ---- Scopes ---- */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /* ---- Relationships ---- */
    public function models()
    {
        return $this->hasMany(VehicleModel::class);
    }
}
