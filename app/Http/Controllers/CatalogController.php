<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Part;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        return $this->buildCatalog($request);
    }

    public function category($slug, Request $request)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return $this->buildCatalog($request, $category);
    }

    public function subcategory($catSlug, $subSlug, Request $request)
    {
        $subcategory = Category::where('slug', $subSlug)->firstOrFail();
        return $this->buildCatalog($request, null, $subcategory);
    }

    private function buildCatalog(Request $request, ?Category $category = null, ?Category $subcategory = null)
    {
        $vehicle = session('selected_vehicle');

        $query = Part::with(['images', 'category'])
            ->where('is_active', true);

        // Category filter
        if ($subcategory) {
            $query->where('sub_category_id', $subcategory->id);
        } elseif ($category) {
            $subIds = $category->children()->pluck('id');
            $query->where(function ($q) use ($category, $subIds) {
                $q->where('category_id', $category->id)
                    ->orWhereIn('sub_category_id', $subIds);
            });
        }

        // Vehicle filter
        if ($vehicle && isset($vehicle['model_id'], $vehicle['year_id'])) {
            $query->forVehicle($vehicle['model_id'], $vehicle['year_id']);
        }

        // Search within catalog
        if ($request->search) {
            $q = $request->search;
            $query->where(function ($sq) use ($q) {
                $sq->where('name', 'like', "%$q%")
                    ->orWhere('part_number', 'like', "%$q%")
                    ->orWhere('oem_number', 'like', "%$q%");
            });
        }

        // Price filter
        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        // Stock filter
        if ($request->in_stock) {
            $query->inStock();
        }

        // Manufacturer filter
        if ($request->manufacturer) {
            $query->where('manufacturer', $request->manufacturer);
        }

        // Sub-category filter (sidebar)
        if ($request->sub_cat) {
            $query->where('sub_category_id', $request->sub_cat);
        }

        // Sort
        $sort = $request->sort ?? 'newest';
        match ($sort) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name_asc'   => $query->orderBy('name'),
            'popular'    => $query->orderByDesc('views'),
            default      => $query->latest(),
        };

        $parts = $query->paginate(config('site.catalog_per_page', 24))->withQueryString();

        // Sidebar data
        $allCategories = Category::whereNull('parent_id')->where('is_active', true)->orderBy('sort_order')->get();
        $subcategories = $category ? $category->children()->where('is_active', true)->get() : collect();
        $manufacturers = Part::where('is_active', true)->whereNotNull('manufacturer')
            ->distinct()->pluck('manufacturer')->sort()->values();

        // Preload wishlist
        if (auth()->check()) {
            auth()->user()->load('wishlistParts');
        }

        return view('catalog.index', compact(
            'parts', 'category', 'subcategory', 'allCategories',
            'subcategories', 'manufacturers', 'sort', 'vehicle'
        ));
    }
}
