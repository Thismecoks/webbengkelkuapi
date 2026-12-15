<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\BookingScheduleService;
use App\Services\ImageOptimizationService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function __construct(
        public ImageOptimizationService $imageService,
        public BookingScheduleService $scheduleService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = Service::query();

        if ($request->filled('category') && $request->input('category') !== 'Semua') {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('search')) {
            $search = strtolower((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(category) LIKE ?', ["%{$search}%"]);
            });
        }

        if ($request->boolean('popular_only')) {
            $query->where('is_popular', true);
        }

        if ($request->boolean('available_only', true)) {
            $query->where('is_available', true);
        }

        $services = $query->orderBy('is_popular', 'desc')->get();
        $today = Carbon::today(BookingScheduleService::TIMEZONE)->toDateString();

        return response()->json([
            'status' => 'success',
            'data' => $services,
            'total' => $services->count(),
            'workshop_status' => $this->scheduleService->getCurrentWorkshopStatus(),
            'today_availability' => $this->scheduleService->getDailyAvailability($today)['summary'],
        ]);
    }

    /**
     * Get real-time workshop time slot availability for a date and optional service.
     */
    public function availability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'service_id' => ['nullable', 'exists:services,id'],
        ]);

        $date = $validated['date'] ?? Carbon::today(BookingScheduleService::TIMEZONE)->toDateString();
        $service = isset($validated['service_id']) ? Service::find($validated['service_id']) : null;
        $userId = ($request->user('sanctum') ?? $request->user())?->id;

        return response()->json([
            'status' => 'success',
            'data' => $this->scheduleService->getDailyAvailability($date, $service, $userId),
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
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif,bmp', 'max:10240'],
            'image_url' => ['nullable', 'string', 'max:2048', $this->imageService->validationRule()],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'includes' => ['nullable', 'array'],
            'is_available' => ['boolean'],
            'is_popular' => ['boolean'],
        ]);

        unset($validated['image']);
        $validated['slug'] = Str::slug($validated['name']).'-'.Str::random(5);

        if ($request->hasFile('image')) {
            $validated['image_url'] = $this->imageService->storeUploadedImage($request->file('image'), 'services', 800);
        } elseif (! empty($validated['image_url'])) {
            $validated['image_url'] = $this->imageService->resolveOrKeepUrl($validated['image_url'], 800);
        } else {
            $validated['image_url'] = $this->imageService->defaultServiceImage($validated['category']);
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
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif,bmp', 'max:10240'],
            'image_url' => ['nullable', 'string', 'max:2048', $this->imageService->validationRule()],
            'duration_minutes' => ['sometimes', 'integer', 'min:1'],
            'includes' => ['nullable', 'array'],
            'is_available' => ['boolean'],
            'is_popular' => ['boolean'],
        ]);

        unset($validated['image']);

        if ($request->hasFile('image')) {
            $validated['image_url'] = $this->imageService->storeUploadedImage($request->file('image'), 'services', 800);
        } elseif (array_key_exists('image_url', $validated)) {
            $category = $validated['category'] ?? $service->category;
            $validated['image_url'] = $this->imageService->resolveOrKeepUrl($validated['image_url'], 800)
                ?? $this->imageService->defaultServiceImage($category);
        }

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
