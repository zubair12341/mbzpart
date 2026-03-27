<?php
namespace App\Http\Controllers;

use App\Models\VehicleMake;
use App\Models\VehicleModel;
use App\Models\VehicleYear;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * AJAX: Return makes for a given year.
     */
    public function makes(Request $request)
    {
        $year = VehicleYear::where('year', $request->year)->first();

        if (! $year) {
            return response()->json([]);
        }

        $makes = VehicleMake::whereHas('models.years', function ($q) use ($year) {
            $q->where('vehicle_years.id', $year->id);
        })
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return response()->json($makes);
    }

    /**
     * AJAX: Return models for a given year + make.
     */
    public function models(Request $request)
    {
        $year = VehicleYear::where('year', $request->year)->first();

        if (! $year || ! $request->make_id) {
            return response()->json([]);
        }

        $models = VehicleModel::where('vehicle_make_id', $request->make_id)
            ->whereHas('years', function ($q) use ($year) {
                $q->where('vehicle_years.id', $year->id);
            })
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'trim', 'slug'])
            ->map(function ($m) {
                return [
                    'id'   => $m->id,
                    'name' => $m->name . ($m->trim ? ' ' . $m->trim : ''),
                ];
            });

        return response()->json($models);
    }

    /**
     * Save selected vehicle to session.
     */
    public function select(Request $request)
    {
        $request->validate([
            'vehicle_model_id' => ['required', 'exists:vehicle_models,id'],
        ]);

        $model = VehicleModel::with('make')->findOrFail($request->vehicle_model_id);

        // We need a year — find the most recent year for this model
        $year = $model->years()->orderByDesc('year')->first();

        $label = ($model->make->name ?? '') . ' ' . $model->name
            . ($model->trim ? ' ' . $model->trim : '')
            . ($year ? ' (' . $year->year . ')' : '');

        session([
            'selected_vehicle' => [
                'model_id' => $model->id,
                'year_id'  => $year?->id,
                'label'    => trim($label),
                'make'     => $model->make->name ?? '',
                'model'    => $model->name,
                'trim'     => $model->trim,
                'year'     => $year?->year,
            ],
        ]);

        return response()->json([
            'success' => true,
            'vehicle' => trim($label),
        ]);
    }

    /**
     * Clear the selected vehicle from session.
     */
    public function clear(Request $request)
    {
        session()->forget('selected_vehicle');
        return response()->json(['success' => true]);
    }
}
