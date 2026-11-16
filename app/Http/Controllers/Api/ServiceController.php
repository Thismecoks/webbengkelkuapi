<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Service::query();

        if ($request->filled('category') && $request->input('category') !== 'Semua') {
            $query->where('category', $request->input('category'));
        }

        if ($request->boolean('popular_only')) {
            $query->where('is_popular', true);
        }

        if ($request->boolean('available_only', true)) {
            $query->where('is_available', true);
        }

        $services = $query->orderBy('is_popular', 'desc')->get();

        return response()->json([
            'status' => 'success',
            'data' => $services,
            'total' => $services->count(),
        ]);
    }

    public function categories(): JsonResponse
    {
        $categories = [
            'Semua',
            'Servis Rutin',
            'Ganti Oli',
            'Tune Up',
            'Balancing & Spooring',
            'Ganti Ban',
            'Servis AC',
            'Servis Rem',
            'Servis Kelistrikan',
            'Cat & Body Repair',
            'Modifikasi',
        ];

        $counts = Service::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category');

        $result = collect($categories)->map(function ($cat) use ($counts) {
            return [
                'name' => $cat,
                'count' => $cat === 'Semua' ? Service::count() : ($counts[$cat] ?? 0),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $result,
        ]);
    }

    public function popular(): JsonResponse
    {
        $popular = Service::where('is_popular', true)->take(6)->get();

        return response()->json([
            'status' => 'success',
            'data' => $popular,
        ]);
    }

    public function show(string $idOrSlug): JsonResponse
    {
        $service = Service::where('id', $idOrSlug)
            ->orWhere('slug', $idOrSlug)
            ->first();

        if (! $service) {
            return response()->json([
                'status' => 'error',
                'message' => 'Layanan servis tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $service,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'min:0'],
            'category' => ['required', 'string'],
            'image_url' => ['nullable', 'string', 'url'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'includes' => ['nullable', 'array'],
            'is_available' => ['boolean'],
            'is_popular' => ['boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']).'-'.Str::random(5);
        if (empty($validated['image_url'])) {
            $validated['image_url'] = 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?w=800&h=400&fit=crop';
        }

        $service = Service::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Layanan servis berhasil ditambahkan.',
            'data' => $service,
        ], 201);
    }

    public function update(Request $request, Service $service): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'min:0'],
            'category' => ['sometimes', 'string'],
            'image_url' => ['nullable', 'string', 'url'],
            'duration_minutes' => ['sometimes', 'integer', 'min:1'],
            'includes' => ['nullable', 'array'],
            'is_available' => ['boolean'],
            'is_popular' => ['boolean'],
        ]);

        $service->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Layanan servis berhasil diperbarui.',
            'data' => $service,
        ]);
    }

    public function destroy(Service $service): JsonResponse
    {
        $service->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Layanan servis berhasil dihapus.',
        ]);
    }
}
