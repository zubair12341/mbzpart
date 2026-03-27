<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartVehicleFitment extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'part_id',
        'vehicle_model_id',
        'vehicle_year_id',
        'notes',
    ];

    public function part()
    {
        return $this->belongsTo(Part::class);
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
