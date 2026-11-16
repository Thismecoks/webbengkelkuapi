<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'rating' => ['required', 'numeric', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        $review = Review::create([
            'product_id' => $product->id,
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'Pelanggan BengkelKu',
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'helpful_count' => 0,
        ]);

        // Recalculate average rating & count
        $avgRating = round($product->reviews()->avg('rating') ?: 0, 1);
        $reviewCount = $product->reviews()->count();

        $product->update([
            'rating' => $avgRating,
            'review_count' => $reviewCount,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Ulasan Anda berhasil dikirim.',
            'data' => $review,
        ], 201);
    }
}
