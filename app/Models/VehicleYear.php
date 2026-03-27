<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleYear extends Model
{
    protected $fillable = ['year', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    /* ---- Scopes ---- */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderByDesc('year');
    }

    /* ---- Relationships ---- */
    public function models()
    {
        return $this->belongsToMany(VehicleModel::class, 'vehicle_model_years');
    }

    public function fitments()
    {
        return $this->hasMany(PartVehicleFitment::class);
    }
}
