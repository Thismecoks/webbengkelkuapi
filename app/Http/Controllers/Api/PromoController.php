<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index(): JsonResponse
    {
        $promos = PromoCode::where('is_active', true)->get();

        return response()->json([
            'status' => 'success',
            'data' => $promos,
        ]);
    }

    public function check(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
            'subtotal' => ['required', 'numeric', 'min:0'],
        ]);

        $code = strtoupper(trim($validated['code']));
        $subtotal = (float) $validated['subtotal'];

        $promo = PromoCode::where('code', $code)
            ->where('is_active', true)
            ->first();

        if (! $promo) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kode promo tidak valid atau telah berakhir.',
            ], 404);
        }

        if ($subtotal < $promo->min_spend) {
            return response()->json([
                'status' => 'error',
                'message' => 'Minimal belanja untuk promo ini adalah Rp '.number_format($promo->min_spend, 0, ',', '.'),
            ], 422);
        }

        if ($promo->type === 'percent') {
            $discount = round(($subtotal * $promo->value) / 100);
        } else {
            $discount = min($promo->value, $subtotal);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Kode promo berhasil digunakan!',
            'data' => [
                'code' => $promo->code,
                'type' => $promo->type,
                'value' => $promo->value,
                'discount' => $discount,
                'final_subtotal' => max(0, $subtotal - $discount),
            ],
        ]);
    }
}
