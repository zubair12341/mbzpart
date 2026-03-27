<?php
namespace App\Http\Controllers;

use App\Models\Part;

class ProductController extends Controller
{
    public function show(string $slug)
    {
        $part = Part::where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'images',
                'category',
                'subCategory',
                'fitments.vehicleModel.make',
                'fitments.vehicleYear',
            ])
            ->firstOrFail();

        // Increment view count
        $part->increment('views');

        // Check fitment for selected vehicle
        $vehicle    = session('selected_vehicle');
        $fits       = null;
        $fitChecked = false;

        if ($vehicle && isset($vehicle['model_id'], $vehicle['year_id'])) {
            $fits       = $part->fitsVehicle($vehicle['model_id'], $vehicle['year_id']);
            $fitChecked = true;
        }

        // Related parts: same category, exclude current
        $relatedParts = Part::with('images')
            ->where('category_id', $part->category_id)
            ->where('id', '!=', $part->id)
            ->where('is_active', true)
            ->inStock()
            ->take(4)
            ->get();

        // Build fitment table: group by make → model → years
        $fitmentTable = [];
        foreach ($part->fitments as $fitment) {
            $make  = $fitment->vehicleModel->make->name ?? 'Unknown';
            $model = $fitment->vehicleModel->full_name ?? 'Unknown';
            $year  = $fitment->vehicleYear->year ?? '—';

            $fitmentTable[$make][$model][] = $year;
        }
        // Sort years within each model
        foreach ($fitmentTable as $make => &$models) {
            foreach ($models as $model => &$years) {
                sort($years);
            }
        }

        // Wishlist check
        $inWishlist = false;
        if (auth()->check()) {
            auth()->user()->load('wishlistParts');
            $inWishlist = auth()->user()->wishlistParts->contains($part->id);
        }

        return view('product.show', compact(
            'part', 'vehicle', 'fits', 'fitChecked',
            'relatedParts', 'fitmentTable', 'inWishlist'
        ));
    }
}
