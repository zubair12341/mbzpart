<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VehicleModel extends Model
{
    protected $fillable = [
        'vehicle_make_id',
        'name',
        'slug',
        'trim',
        'is_active',
        'sort_order',
    ];

    protected $casts = ['is_active' => 'boolean'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $base = Str::slug($model->name . ($model->trim ? '-' . $model->trim : ''));
                $slug = $base;
                $i    = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $model->slug = $slug;
            }
        });
    }

    /* ---- Accessors ---- */
    public function getFullNameAttribute(): string
    {
        return $this->name . ($this->trim ? ' ' . $this->trim : '');
    }

    /* ---- Scopes ---- */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /* ---- Relationships ---- */
    public function make()
    {
        return $this->belongsTo(VehicleMake::class, 'vehicle_make_id');
    }

    public function years()
    {
        return $this->belongsToMany(VehicleYear::class, 'vehicle_model_years');
    }

    public function fitments()
    {
        return $this->hasMany(PartVehicleFitment::class);
    }

    public function parts()
    {
        return $this->belongsToMany(Part::class, 'part_vehicle_fitments', 'vehicle_model_id', 'part_id');
    }
}
