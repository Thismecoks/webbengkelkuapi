<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ImageOptimizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct(public ImageOptimizationService $imageService) {}

    public function index(Request $request): JsonResponse
    {
        $query = Product::query();

        // Filter Category
        if ($request->filled('category') && $request->input('category') !== 'Semua') {
            $query->where('category', $request->input('category'));
        }

        // Search Query
        if ($request->filled('search')) {
            $search = strtolower($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(brand) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(sku) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"]);
            });
        }

        // Filter Popular / New / Discount
        if ($request->boolean('popular_only')) {
            $query->where('is_popular', true);
        }
        if ($request->boolean('new_only')) {
            $query->where('is_new', true);
        }
        if ($request->boolean('discount_only')) {
            $query->whereNotNull('original_price')->whereColumn('original_price', '>', 'price');
        }

        // Sorting
        $sortBy = $request->input('sort', 'Populer');
        switch ($sortBy) {
            case 'Harga Terendah':
                $query->orderBy('price', 'asc');
                break;
            case 'Harga Tertinggi':
                $query->orderBy('price', 'desc');
                break;
            case 'Rating Tertinggi':
                $query->orderBy('rating', 'desc');
                break;
            case 'Terbaru':
                $query->orderBy('is_new', 'desc')->latest();
                break;
            case 'Populer':
            default:
                $query->orderBy('is_popular', 'desc')->orderBy('review_count', 'desc');
                break;
        }

        if ($request->boolean('all')) {
            $products = $query->get();

            return response()->json([
                'status' => 'success',
                'data' => $products,
                'total' => $products->count(),
            ]);
        }

        $perPage = (int) $request->input('per_page', 12);
        $paginated = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $paginated->items(),
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'per_page' => $paginated->perPage(),
                'total' => $paginated->total(),
            ],
        ]);
    }

    public function categories(): JsonResponse
    {
        $categories = [
            'Semua',
            'Oli & Pelumas',
            'Ban & Velg',
            'Aki & Elektrik',
            'Filter',
            'Rem & Kopling',
            'Lampu',
            'Aksesoris',
            'Body & Cat',
            'Mesin',
        ];

        $counts = Product::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category');

        $result = collect($categories)->map(function ($cat) use ($counts) {
            return [
                'name' => $cat,
                'count' => $cat === 'Semua' ? Product::count() : ($counts[$cat] ?? 0),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $result,
        ]);
    }

    public function featured(): JsonResponse
    {
        $popular = Product::where('is_popular', true)->take(8)->get();
        $newProducts = Product::where('is_new', true)->take(8)->get();
        $discounted = Product::whereNotNull('original_price')
            ->whereColumn('original_price', '>', 'price')
            ->take(8)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'popular' => $popular,
                'new' => $newProducts,
                'discounted' => $discounted,
            ],
        ]);
    }

    public function show(string $idOrSlug): JsonResponse
    {
        $product = Product::where('id', $idOrSlug)
            ->orWhere('slug', $idOrSlug)
            ->with(['reviews.user'])
            ->first();

        if (! $product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan.',
            ], 404);
        }

        $related = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'product' => $product,
                'related' => $related,
            ],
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
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif,bmp', 'max:10240'],
            'image_url' => ['nullable', 'string', 'max:2048', $this->imageService->validationRule()],
            'images' => ['nullable', 'array'],
            'images.*' => ['nullable', 'string', 'max:2048', $this->imageService->validationRule()],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'mimes:jpeg,jpg,png,webp,gif,bmp', 'max:10240'],
            'stock' => ['required', 'integer', 'min:0'],
            'brand' => ['nullable', 'string', 'max:100'],
            'sku' => ['nullable', 'string', 'max:100', 'unique:products,sku'],
            'is_popular' => ['boolean'],
            'is_new' => ['boolean'],
            'specifications' => ['nullable', 'array'],
            'compatible_vehicles' => ['nullable', 'array'],
        ]);

        unset($validated['image'], $validated['gallery']);
        $validated['slug'] = Str::slug($validated['name']).'-'.Str::random(5);

        if ($request->hasFile('image')) {
            $validated['image_url'] = $this->imageService->storeUploadedImage($request->file('image'), 'products', 800);
        } elseif (! empty($validated['image_url'])) {
            $validated['image_url'] = $this->imageService->resolveOrKeepUrl($validated['image_url'], 800);
        } else {
            $validated['image_url'] = $this->imageService->defaultProductImage($validated['category']);
        }

        $galleryUrls = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $galleryFile) {
                $galleryUrls[] = $this->imageService->storeUploadedImage($galleryFile, 'products', 800);
            }
        }
        if (! empty($validated['images']) && is_array($validated['images'])) {
            foreach ($validated['images'] as $img) {
                $resolved = $this->imageService->resolveOrKeepUrl(is_string($img) ? $img : null, 800);
                if ($resolved !== null) {
                    $galleryUrls[] = $resolved;
                }
            }
        }

        $validated['images'] = ! empty($galleryUrls) ? array_values(array_unique($galleryUrls)) : [$validated['image_url']];

        $product = Product::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil ditambahkan.',
            'data' => $product,
        ], 201);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'min:0'],
            'category' => ['sometimes', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif,bmp', 'max:10240'],
            'image_url' => ['nullable', 'string', 'max:2048', $this->imageService->validationRule()],
            'images' => ['nullable', 'array'],
            'images.*' => ['nullable', 'string', 'max:2048', $this->imageService->validationRule()],
            'stock' => ['sometimes', 'integer', 'min:0'],
            'brand' => ['nullable', 'string', 'max:100'],
            'sku' => ['nullable', 'string', 'max:100', 'unique:products,sku,'.$product->id],
            'is_popular' => ['boolean'],
            'is_new' => ['boolean'],
            'specifications' => ['nullable', 'array'],
            'compatible_vehicles' => ['nullable', 'array'],
        ]);

        unset($validated['image']);

        if ($request->hasFile('image')) {
            $validated['image_url'] = $this->imageService->storeUploadedImage($request->file('image'), 'products', 800);
        } elseif (array_key_exists('image_url', $validated)) {
            $category = $validated['category'] ?? $product->category;
            $validated['image_url'] = $this->imageService->resolveOrKeepUrl($validated['image_url'], 800)
                ?? $this->imageService->defaultProductImage($category);
        }

        if (isset($validated['images']) && is_array($validated['images'])) {
            $resolved = [];
            foreach ($validated['images'] as $img) {
                $url = $this->imageService->resolveOrKeepUrl(is_string($img) ? $img : null, 800);
                if ($url !== null) {
                    $resolved[] = $url;
                }
            }
            $validated['images'] = $resolved;
        }

        $product->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil diperbarui.',
            'data' => $product,
        ]);
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil dihapus.',
        ]);
    }

    public function togglePopular(Product $product): JsonResponse
    {
        $product->is_popular = ! $product->is_popular;
        $product->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Status populer produk berhasil diubah.',
            'data' => [
                'id' => $product->id,
                'is_popular' => $product->is_popular,
            ],
        ]);
    }

    public function updateStock(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $product->update(['stock' => $validated['stock']]);

        return response()->json([
            'status' => 'success',
            'message' => 'Stok produk berhasil diperbarui.',
            'data' => [
                'id' => $product->id,
                'stock' => $product->stock,
            ],
        ]);
    }
}
