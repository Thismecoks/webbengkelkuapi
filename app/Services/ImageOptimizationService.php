<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImageOptimizationService
{
    /**
     * Map product categories to fast local default images.
     *
     * @var array<string, string>
     */
    private const PRODUCT_CATEGORY_DEFAULTS = [
        'Oli & Pelumas' => '/images/placeholders/cat-oli.svg',
        'Ban & Velg' => '/images/placeholders/cat-ban.svg',
        'Aki & Elektrik' => '/images/placeholders/cat-aki.svg',
        'Filter' => '/images/placeholders/cat-filter.svg',
        'Rem & Kopling' => '/images/placeholders/cat-rem.svg',
        'Lampu' => '/images/placeholders/cat-lampu.svg',
        'Aksesoris' => '/images/placeholders/cat-aksesoris.svg',
        'Mesin' => '/images/placeholders/cat-mesin.svg',
    ];

    /**
     * Get the default local image path for a product category.
     */
    public function defaultProductImage(?string $category = null): string
    {
        if ($category && isset(self::PRODUCT_CATEGORY_DEFAULTS[$category])) {
            return self::PRODUCT_CATEGORY_DEFAULTS[$category];
        }

        return '/images/placeholders/product-default.svg';
    }

    /**
     * Get the default local image path for a service.
     */
    public function defaultServiceImage(?string $category = null): string
    {
        return '/images/placeholders/service-default.svg';
    }

    /**
     * Get the default local image path for a banner.
     */
    public function defaultBannerImage(): string
    {
        return '/images/placeholders/banner-default.svg';
    }

    /**
     * Get the default local image path for a user avatar.
     */
    public function defaultAvatarImage(): string
    {
        return '/images/placeholders/avatar-default.svg';
    }

    /**
     * Validate that an image reference is either a local /images/... path or a valid HTTP/HTTPS URL.
     */
    public function isValidImageReference(mixed $value): bool
    {
        if (! is_string($value) || $value === '') {
            return false;
        }

        if (str_starts_with($value, '/images/') && ! str_contains($value, '..')) {
            return true;
        }

        if (! filter_var($value, FILTER_VALIDATE_URL)) {
            return false;
        }

        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }

    /**
     * Validation closure accepting local /images/... paths or HTTP(S) URLs.
     */
    public function validationRule(): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail): void {
            if ($value !== null && $value !== '' && ! $this->isValidImageReference($value)) {
                $fail('Format URL gambar tidak valid.');
            }
        };
    }

    /**
     * Resolve and cache an external URL to local WebP, keeping the original URL if caching fails.
     */
    public function resolveOrKeepUrl(?string $url, int $maxDimension = 800, int $quality = 82): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $trimmed = trim($url);

        return $this->resolveAndCacheUrl($trimmed, $maxDimension, $quality) ?? $trimmed;
    }

    /**
     * Store an uploaded image file as a resized, compressed WebP in public/images/uploads.
     */
    public function storeUploadedImage(
        UploadedFile $file,
        string $folder = 'products',
        int $maxDimension = 800,
        int $quality = 82
    ): string {
        $safeFolder = in_array($folder, ['products', 'services', 'banners', 'avatars'], true) ? $folder : 'products';
        $filename = Str::uuid()->toString().'.webp';
        $relativePath = "images/uploads/{$safeFolder}/{$filename}";

        $binary = file_get_contents($file->getRealPath());
        if ($binary !== false && $this->optimizeBinaryToWebp($binary, $relativePath, $maxDimension, $quality)) {
            return '/'.$relativePath;
        }

        // Fallback: store original file if GD cannot decode it
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $fallbackRelative = "images/uploads/{$safeFolder}/".Str::uuid()->toString().".{$ext}";
        $destination = public_path($fallbackRelative);
        File::ensureDirectoryExists(dirname($destination));
        File::copy($file->getRealPath(), $destination);

        return '/'.$fallbackRelative;
    }

    /**
     * Resolve a URL or local path; if external, attempt to download, resize, and cache locally as WebP.
     */
    public function resolveAndCacheUrl(?string $url, int $maxDimension = 800, int $quality = 82): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $url = trim($url);

        if (str_starts_with($url, '/images/') && ! str_contains($url, '..')) {
            return $url;
        }

        // Normalize URLs pointing to our own /images/ directory
        $path = (string) parse_url($url, PHP_URL_PATH);
        if ($path !== '' && str_starts_with($path, '/images/') && ! str_contains($path, '..') && File::exists(public_path(ltrim($path, '/')))) {
            return $path;
        }

        $cachedFullPath = $this->getCachedProxyFilePath($url, $maxDimension, $quality);
        if ($cachedFullPath !== null) {
            $relative = str_replace(['\\', public_path().DIRECTORY_SEPARATOR, public_path().'/'], ['/', '', ''], $cachedFullPath);

            return '/'.ltrim($relative, '/');
        }

        return null;
    }

    /**
     * Download (if not cached), resize, and convert a remote image URL to a local WebP file path.
     * Returns the absolute file path in public/images/cache, or null if unreachable/invalid.
     */
    public function getCachedProxyFilePath(string $url, int $maxDimension = 600, int $quality = 82): ?string
    {
        $maxDimension = max(100, min(1200, $maxDimension));
        $cacheKey = sha1($url).'_'.$maxDimension;
        $relativePath = "images/cache/{$cacheKey}.webp";
        $fullPath = public_path($relativePath);

        if (File::exists($fullPath) && File::size($fullPath) > 0) {
            return $fullPath;
        }

        if (! $this->isSafeExternalUrl($url)) {
            return null;
        }

        try {
            $response = Http::timeout(6)
                ->connectTimeout(3)
                ->withOptions([
                    'verify' => false,
                    'allow_redirects' => ['max' => 5],
                ])
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36',
                    'Accept' => 'image/webp,image/avif,image/apng,image/*,*/*;q=0.8',
                ])
                ->get($url);

            if (! $response->successful()) {
                return null;
            }

            $binary = $response->body();
            if ($binary === '' || strlen($binary) > 8 * 1024 * 1024) {
                return null;
            }

            if ($this->optimizeBinaryToWebp($binary, $relativePath, $maxDimension, $quality)) {
                return $fullPath;
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    /**
     * Resize and encode raw image binary into an optimized WebP file inside public/.
     */
    public function optimizeBinaryToWebp(
        string $binary,
        string $relativePublicPath,
        int $maxDimension = 800,
        int $quality = 82
    ): bool {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagewebp')) {
            return false;
        }

        $sourceImage = @imagecreatefromstring($binary);
        if ($sourceImage === false) {
            return false;
        }

        $srcWidth = imagesx($sourceImage);
        $srcHeight = imagesy($sourceImage);

        if ($srcWidth <= 0 || $srcHeight <= 0) {
            imagedestroy($sourceImage);

            return false;
        }

        $targetWidth = $srcWidth;
        $targetHeight = $srcHeight;

        if ($srcWidth > $maxDimension || $srcHeight > $maxDimension) {
            $ratio = min($maxDimension / $srcWidth, $maxDimension / $srcHeight);
            $targetWidth = max(1, (int) round($srcWidth * $ratio));
            $targetHeight = max(1, (int) round($srcHeight * $ratio));
        }

        $destImage = imagecreatetruecolor($targetWidth, $targetHeight);
        if ($destImage === false) {
            imagedestroy($sourceImage);

            return false;
        }

        imagealphablending($destImage, false);
        imagesavealpha($destImage, true);
        $transparent = imagecolorallocatealpha($destImage, 0, 0, 0, 127);
        imagefill($destImage, 0, 0, $transparent);

        imagecopyresampled(
            $destImage,
            $sourceImage,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $srcWidth,
            $srcHeight
        );

        $fullPath = public_path(ltrim($relativePublicPath, '/'));
        File::ensureDirectoryExists(dirname($fullPath));

        $saved = @imagewebp($destImage, $fullPath, $quality);

        imagedestroy($sourceImage);
        imagedestroy($destImage);

        return $saved && File::exists($fullPath) && File::size($fullPath) > 0;
    }

    /**
     * Prevent SSRF by blocking non-HTTP(S) schemes and private/reserved IP addresses.
     */
    public function isSafeExternalUrl(string $url): bool
    {
        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $parts = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            return false;
        }

        if (in_array($host, ['localhost', '127.0.0.1', '::1', '0.0.0.0'], true)) {
            return false;
        }

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
        }

        $resolvedIp = @gethostbyname($host);
        if ($resolvedIp !== $host && filter_var($resolvedIp, FILTER_VALIDATE_IP)) {
            return filter_var($resolvedIp, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
        }

        return true;
    }
}
