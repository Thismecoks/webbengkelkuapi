<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Order::with(['items', 'user'])->latest();

        if (! $user || ! $user->is_admin) {
            $query->where('user_id', $user?->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $orders = $query->get();

        return response()->json([
            'status' => 'success',
            'data' => $orders,
            'total' => $orders->count(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'shipping_method' => ['required', 'string'],
            'shipping_cost' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'string'],
            'shipping_address' => ['required', 'string'],
            'notes' => ['nullable', 'string', 'max:500'],
            'promo_code' => ['nullable', 'string'],
        ]);

        return DB::transaction(function () use ($validated, $user) {
            $subtotal = 0;
            $itemsData = [];

            // Calculate items subtotal and verify stock
            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $itemSubtotal = $product->price * $item['quantity'];
                $subtotal += $itemSubtotal;

                // Deduct stock if in stock
                if ($product->stock >= $item['quantity']) {
                    $product->decrement('stock', $item['quantity']);
                }

                $itemsData[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $itemSubtotal,
                    'image_url' => $product->image_url,
                ];
            }

            // Calculate promo discount
            $discount = 0;
            if (! empty($validated['promo_code'])) {
                $promo = PromoCode::where('code', strtoupper(trim($validated['promo_code'])))
                    ->where('is_active', true)
                    ->first();

                if ($promo && $subtotal >= $promo->min_spend) {
                    if ($promo->type === 'percent') {
                        $discount = round(($subtotal * $promo->value) / 100);
                    } else {
                        $discount = min($promo->value, $subtotal);
                    }
                }
            }

            $shippingCost = (float) $validated['shipping_cost'];
            $total = max(0, $subtotal + $shippingCost - $discount);

            $orderNumber = 'BK'.now()->format('ymd').strtoupper(Str::random(4));

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $user?->id,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount' => $discount,
                'total' => $total,
                'status' => 'Menunggu Konfirmasi',
                'payment_method' => $validated['payment_method'],
                'shipping_method' => $validated['shipping_method'],
                'shipping_address' => $validated['shipping_address'],
                'notes' => $validated['notes'] ?? null,
                'promo_code' => $validated['promo_code'] ?? null,
            ]);

            foreach ($itemsData as $item) {
                $order->items()->create($item);
            }

            // Loyalty points reward
            if ($user) {
                $pointsEarned = max(10, (int) round($total / 10000));
                $user->increment('loyalty_points', $pointsEarned);

                Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Pesanan Berhasil Dibuat 🛍️',
                    'message' => "Pesanan #{$order->order_number} berhasil dibuat. Anda mendapatkan +{$pointsEarned} poin loyalitas!",
                    'type' => 'order',
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Pesanan berhasil dibuat.',
                'data' => $order->load('items'),
            ], 201);
        });
    }

    public function show(string $idOrOrderNumber): JsonResponse
    {
        $order = Order::where('id', $idOrOrderNumber)
            ->orWhere('order_number', $idOrOrderNumber)
            ->with(['items.product', 'user'])
            ->first();

        if (! $order) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $order,
        ]);
    }

    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Menunggu Konfirmasi,Dikonfirmasi,Diproses,Siap Diambil,Selesai,Dibatalkan'],
        ]);

        $order->update(['status' => $validated['status']]);

        if ($order->user_id) {
            Notification::create([
                'user_id' => $order->user_id,
                'title' => "Status Pesanan #{$order->order_number} Diperbarui",
                'message' => "Pesanan Anda sekarang berstatus: {$validated['status']}.",
                'type' => 'order',
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Status pesanan berhasil diubah.',
            'data' => $order->fresh(['items', 'user']),
        ]);
    }

    public function cancel(Order $order): JsonResponse
    {
        if ($order->status === 'Selesai') {
            return response()->json([
                'status' => 'error',
                'message' => 'Pesanan yang sudah selesai tidak dapat dibatalkan.',
            ], 422);
        }

        $order->update(['status' => 'Dibatalkan']);

        // Restore product stock
        foreach ($order->items as $item) {
            if ($item->product_id) {
                Product::where('id', $item->product_id)->increment('stock', $item->quantity);
            }
        }

        if ($order->user_id) {
            Notification::create([
                'user_id' => $order->user_id,
                'title' => "Pesanan #{$order->order_number} Dibatalkan",
                'message' => 'Pesanan Anda telah dibatalkan.',
                'type' => 'order',
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Pesanan berhasil dibatalkan.',
            'data' => $order->fresh('items'),
        ]);
    }
}
