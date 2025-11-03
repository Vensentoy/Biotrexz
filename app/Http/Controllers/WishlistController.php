<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    /**
     * ❤️ Show user's wishlist.
     */
    public function index()
    {
        if (Auth::check()) {
            // Logged-in user → fetch wishlist from DB
            $wishlist = Wishlist::where('user_id', Auth::id())
                ->orderByDesc('id')
                ->get();
        } else {
            // Guest user → empty collection (no DB access)
            $wishlist = collect();
        }

        return view('wishlist', compact('wishlist'));
    }

    /**
     * ➕ Add a product to the wishlist.
     */
    public function add(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please log in to use wishlist.'
            ]);
        }

        $exists = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Already in wishlist.'
            ]);
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'product_name' => $request->product_name,
            'price' => $request->price,
            'image' => $request->image,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Added to wishlist.'
        ]);
    }

    /**
     * ❌ Remove an item from wishlist.
     */
    public function remove($productId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Not logged in.'
            ]);
        }

        $deleted = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->delete();

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Item removed.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Item not found.'
            ]);
        }
    }
    public function fetch()
{
    if (!auth()->check()) {
        return response()->json([]);
    }

    $wishlist = \App\Models\Wishlist::where('user_id', auth()->id())
        ->pluck('product_id')
        ->toArray();

    return response()->json($wishlist);
}

}
