<?php
namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function toggle(Request $request)
    {
        $request->validate([
            'part_id' => ['required', 'exists:parts,id'],
        ]);

        $userId = auth()->id();
        $partId = $request->part_id;

        $existing = Wishlist::where('user_id', $userId)
            ->where('part_id', $partId)
            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['added' => false]);
        }

        Wishlist::create(['user_id' => $userId, 'part_id' => $partId]);
        return response()->json(['added' => true]);
    }
}
