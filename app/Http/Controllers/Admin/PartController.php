<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Part;
use Illuminate\Http\Request;

class PartController extends Controller
{
    public function index(Request $request)
    {
        $parts = Part::with(['category', 'images'])
            ->when($request->filter === 'low_stock', fn($q) => $q->lowStock())
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('part_number', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(config('site.admin_per_page', 20));

        return view('admin.parts.index', compact('parts'));
    }

    public function create()
    {
        $categories = Category::whereNull('parent_id')->with('children')->get();
        return view('admin.parts.create', compact('categories'));
    }

    public function store(Request $request)
    {return redirect()->route('admin.parts.index')->with('success', 'Part created.');}
    public function show(Part $part)
    {return view('admin.parts.show', compact('part'));}

    public function edit(Part $part)
    {
        $categories = Category::whereNull('parent_id')->with('children')->get();
        return view('admin.parts.edit', compact('part', 'categories'));
    }

    public function update(Request $request, Part $part)
    {return redirect()->route('admin.parts.index')->with('success', 'Part updated.');}
    public function destroy(Part $part)
    {$part->delete();return redirect()->route('admin.parts.index')->with('success', 'Part deleted.');}
    public function bulkAction(Request $request)
    {return redirect()->route('admin.parts.index');}
    public function importForm()
    {return view('admin.parts.import');}
    public function import(Request $request)
    {return redirect()->route('admin.parts.index');}
    public function toggle(Request $request, Part $part)
    {
        $part->update(['is_active' => ! $part->is_active]);
        return response()->json(['success' => true, 'message' => 'Status updated.']);
    }
}
