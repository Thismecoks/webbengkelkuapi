<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ImageOptimizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Track uploaded test files for cleanup.
     *
     * @var array<int, string>
     */
    private array $createdFiles = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $path) {
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        parent::tearDown();
    }

    public function test_all_seeded_records_have_existing_local_images(): void
    {
        foreach (Product::all() as $product) {
            $this->assertStringStartsWith('/images/', (string) $product->image_url);
            $this->assertFileExists(public_path(ltrim((string) $product->image_url, '/')));
        }

        foreach (Service::all() as $service) {
            $this->assertStringStartsWith('/images/', (string) $service->image_url);
            $this->assertFileExists(public_path(ltrim((string) $service->image_url, '/')));
        }

        foreach (Banner::all() as $banner) {
            $this->assertStringStartsWith('/images/', (string) $banner->image_url);
            $this->assertFileExists(public_path(ltrim((string) $banner->image_url, '/')));
        }

        foreach (User::all() as $user) {
            $this->assertStringStartsWith('/images/', (string) $user->avatar_url);
            $this->assertFileExists(public_path(ltrim((string) $user->avatar_url, '/')));
        }
    }

    public function test_admin_can_upload_and_convert_product_image_to_webp(): void
    {
        $admin = User::where('email', 'admin@bengkelku.com')->firstOrFail();
        $file = UploadedFile::fake()->image('motul-oil.png', 1600, 1200);

        $response = $this->actingAs($admin, 'sanctum')->post('/api/admin/upload-image', [
            'image' => $file,
            'folder' => 'products',
        ], ['Accept' => 'application/json']);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success');

        $url = $response->json('data.url');
        $this->assertStringStartsWith('/images/uploads/products/', $url);
        $this->assertStringEndsWith('.webp', $url);

        $fullPath = public_path(ltrim($url, '/'));
        $this->createdFiles[] = $fullPath;
        $this->assertFileExists($fullPath);

        $dimensions = getimagesize($fullPath);
        $this->assertNotFalse($dimensions);
        $this->assertLessThanOrEqual(800, $dimensions[0]);
        $this->assertLessThanOrEqual(800, $dimensions[1]);
    }

    public function test_non_admin_cannot_upload_images(): void
    {
        $customer = User::where('email', 'budi@gmail.com')->firstOrFail();
        $file = UploadedFile::fake()->image('avatar.jpg', 400, 400);

        $response = $this->actingAs($customer, 'sanctum')->post('/api/admin/upload-image', [
            'image' => $file,
            'folder' => 'products',
        ], ['Accept' => 'application/json']);

        $response->assertStatus(403);
    }

    public function test_creating_product_without_image_uses_fast_local_category_default(): void
    {
        $admin = User::where('email', 'admin@bengkelku.com')->firstOrFail();

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/admin/products', [
            'name' => 'Oli Mesin Motul 300V',
            'category' => 'Oli & Pelumas',
            'brand' => 'Motul',
            'price' => 275000,
            'stock' => 15,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.image_url', '/images/placeholders/cat-oli.svg')
            ->assertJsonPath('data.images.0', '/images/placeholders/cat-oli.svg');
    }

    public function test_creating_product_with_uploaded_image_stores_optimized_webp(): void
    {
        $admin = User::where('email', 'admin@bengkelku.com')->firstOrFail();
        $file = UploadedFile::fake()->image('busi-baru.jpg', 1200, 1200);

        $response = $this->actingAs($admin, 'sanctum')->post('/api/admin/products', [
            'name' => 'Busi Denso Iridium Power',
            'category' => 'Mesin',
            'brand' => 'Denso',
            'price' => 95000,
            'stock' => 40,
            'image' => $file,
        ], ['Accept' => 'application/json']);

        $response->assertStatus(201);
        $url = $response->json('data.image_url');
        $this->assertStringStartsWith('/images/uploads/products/', $url);
        $this->assertStringEndsWith('.webp', $url);

        $fullPath = public_path(ltrim($url, '/'));
        $this->createdFiles[] = $fullPath;
        $this->assertFileExists($fullPath);
    }

    public function test_image_proxy_returns_local_fallback_for_invalid_or_ssrf_urls(): void
    {
        $response = $this->get('/img-opt?url='.urlencode('http://127.0.0.1/secret.png').'&type=product&cat='.urlencode('Mesin'));

        $response->assertStatus(200);
        $this->assertStringContainsString('image/svg+xml', (string) $response->headers->get('Content-Type'));
    }
}
