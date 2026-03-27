<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Part;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q       = trim($request->q ?? '');
        $vehicle = session('selected_vehicle');

        if (strlen($q) < 1) {
            $empty = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 24);
            return view('search.index', [
                'parts'      => $empty, 'query'            => '', 'vehicle' => $vehicle,
                'categories' => collect(), 'manufacturers' => collect(),
                'sort'       => 'newest', 'q'              => '',
            ]);
        }

        $query = Part::with(['images', 'category'])->where('is_active', true)
            ->where(function ($sq) use ($q) {
                $sq->where('name', 'like', "%{$q}%")
                    ->orWhere('part_number', 'like', "%{$q}%")
                    ->orWhere('oem_number', 'like', "%{$q}%")
                    ->orWhere('manufacturer', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });

        if ($vehicle && isset($vehicle['model_id'], $vehicle['year_id'])) {
            if ($request->boolean('vehicle_filter', true)) {
                $query->forVehicle($vehicle['model_id'], $vehicle['year_id']);
            }
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->in_stock) {
            $query->inStock();
        }

        $sort = $request->sort ?? 'relevant';
        match ($sort) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name_asc'   => $query->orderBy('name'),
            'newest'     => $query->latest(),
            default      => $query->orderByRaw(
                "CASE WHEN part_number LIKE ? THEN 1 WHEN oem_number LIKE ? THEN 2 WHEN name LIKE ? THEN 3 ELSE 4 END",
                ["%{$q}%", "%{$q}%", "%{$q}%"]
            ),
        };

        $parts = $query->paginate(config('site.catalog_per_page', 24))->withQueryString();

        $categories = Category::whereNull('parent_id')
            ->whereHas('parts', fn($p) => $p->where('is_active', true)
                    ->where(fn($sq) => $sq->where('name', 'like', "%{$q}%")
                            ->orWhere('part_number', 'like', "%{$q}%")
                            ->orWhere('oem_number', 'like', "%{$q}%")))->get();

        $manufacturers = Part::where('is_active', true)->whereNotNull('manufacturer')
            ->where(fn($sq) => $sq->where('name', 'like', "%{$q}%")
                    ->orWhere('part_number', 'like', "%{$q}%")
                    ->orWhere('oem_number', 'like', "%{$q}%"))
            ->distinct()->pluck('manufacturer')->sort()->values();

        if (auth()->check()) {
            auth()->user()->load('wishlistParts');
        }

        return view('search.index', compact('parts', 'query', 'vehicle', 'categories', 'manufacturers', 'sort'))
            ->with('q', $q);
    }

    public function suggestions(Request $request)
    {
        $q = trim($request->q ?? '');
        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $vehicle = session('selected_vehicle');
        $query   = Part::with('images')->where('is_active', true)
            ->where(fn($sq) => $sq->where('name', 'like', "%{$q}%")
                    ->orWhere('part_number', 'like', "%{$q}%")
                    ->orWhere('oem_number', 'like', "%{$q}%"));

        if ($vehicle && isset($vehicle['model_id'], $vehicle['year_id'])) {
            $query->forVehicle($vehicle['model_id'], $vehicle['year_id']);
        }

        return response()->json(
            $query->take(8)->get()->map(fn($p) => [
                'name'        => $p->name,
                'part_number' => $p->part_number,
                'oem_number'  => $p->oem_number,
                'price'       => '$' . number_format($p->current_price, 2),
                'image'       => $p->primary_image_url,
                'url'         => route('product.show', $p->slug),
            ])
        );
    }
}
