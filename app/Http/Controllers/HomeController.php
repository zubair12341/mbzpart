<?php
namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Part;
use App\Models\VehicleYear;

class HomeController extends Controller
{
    public function index()
    {
        // Year list for selector (descending)
        $years = VehicleYear::active()->pluck('year');

        // Top-level categories with part counts
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Featured parts — if vehicle selected, filter to fitting parts
        $vehicle       = session('selected_vehicle');
        $featuredQuery = Part::featured()->with(['images', 'category'])->inStock();

        if ($vehicle && isset($vehicle['model_id']) && isset($vehicle['year_id'])) {
            $featuredQuery->forVehicle($vehicle['model_id'], $vehicle['year_id']);
        }

        $featuredParts = $featuredQuery->take(8)->get();

        // Fall back to any featured parts if vehicle filter returns none
        if ($featuredParts->isEmpty()) {
            $featuredParts = Part::featured()->with(['images', 'category'])->inStock()->take(8)->get();
        }

        // Preload wishlist IDs for auth user (avoids N+1 in part-card partial)
        if (auth()->check()) {
            auth()->user()->load('wishlistParts');
        }

        $banners = Banner::active()
            ->where('position', 'hero')
            ->orderBy('sort_order')
            ->get();

        return view('home', compact('years', 'categories', 'featuredParts', 'banners'));
    }
}
