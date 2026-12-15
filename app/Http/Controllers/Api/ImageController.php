<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ImageOptimizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ImageController extends Controller
{
    public function __construct(public ImageOptimizationService $imageService) {}

    /**
     * Upload and optimize an image to WebP for products, services, banners, or avatars.
     */
    public function upload(Request $request): JsonResponse
    {
        if (! $request->user()?->is_admin) {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya admin yang dapat mengunggah gambar.',
            ], 403);
        }

        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,jpg,png,webp,gif,bmp', 'max:10240'],
            'folder' => ['nullable', 'string', 'in:products,services,banners,avatars'],
        ]);

        $folder = $validated['folder'] ?? 'products';
        $maxDimension = $folder === 'banners' ? 1200 : ($folder === 'avatars' ? 300 : 800);
        $url = $this->imageService->storeUploadedImage($request->file('image'), $folder, $maxDimension);

        $fullPath = public_path(ltrim($url, '/'));
        $sizeBytes = File::exists($fullPath) ? File::size($fullPath) : 0;

        return response()->json([
            'status' => 'success',
            'message' => 'Gambar berhasil diunggah dan dioptimasi.',
            'data' => [
                'url' => $url,
                'size_bytes' => $sizeBytes,
            ],
        ], 201);
    }

    /**
     * Proxy, resize, convert to WebP, and cache any external image URL for faster loading.
     */
    public function proxy(Request $request): BinaryFileResponse
    {
        $url = trim((string) $request->query('url', ''));
        $maxDimension = (int) $request->query('w', 600);
        $type = (string) $request->query('type', 'product');
        $category = $request->query('cat');

        if ($url !== '' && str_starts_with($url, '/images/') && ! str_contains($url, '..')) {
            $localPath = public_path(ltrim($url, '/'));
            if (File::exists($localPath)) {
                return response()->file($localPath, [
                    'Cache-Control' => 'public, max-age=31536000, immutable',
                ]);
            }
        }

        if ($url !== '') {
            $cachedPath = $this->imageService->getCachedProxyFilePath($url, $maxDimension);
            if ($cachedPath !== null && File::exists($cachedPath)) {
                return response()->file($cachedPath, [
                    'Content-Type' => 'image/webp',
                    'Cache-Control' => 'public, max-age=31536000, immutable',
                ]);
            }
        }

        $fallbackRelative = match ($type) {
            'service' => $this->imageService->defaultServiceImage(is_string($category) ? $category : null),
            'banner' => $this->imageService->defaultBannerImage(),
            'avatar' => $this->imageService->defaultAvatarImage(),
            default => $this->imageService->defaultProductImage(is_string($category) ? $category : null),
        };

        $fallbackPath = public_path(ltrim($fallbackRelative, '/'));
        if (! File::exists($fallbackPath)) {
            $fallbackPath = public_path('images/placeholders/product-default.svg');
        }

        $contentType = str_ends_with($fallbackPath, '.svg') ? 'image/svg+xml' : 'image/webp';

        return response()->file($fallbackPath, [
            'Content-Type' => $contentType,
            'Cache-Control' => 'public, max-age=300',
        ]);
    }
}
