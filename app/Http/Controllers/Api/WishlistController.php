<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $products = Product::whereHas('wishlists', function ($q) use ($request) {
            $q->where('user_id', $request->user()->id);
        })->get();

        return response()->json([
            'status' => 'success',
            'data' => $products,
            'wishlist_ids' => $products->pluck('id')->values(),
        ]);
    }

    public function toggle(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $user = $request->user();
        $productId = $validated['product_id'];

        $existing = Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            $existing->delete();
            $isWishlisted = false;
            $message = 'Produk dihapus dari wishlist.';
        } else {
            Wishlist::create([
                'user_id' => $user->id,
                'product_id' => $productId,
            ]);
            $isWishlisted = true;
            $message = 'Produk ditambahkan ke wishlist.';
        }

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => [
                'product_id' => $productId,
                'is_wishlisted' => $isWishlisted,
            ],
        ]);
    }
}
