<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BengkelKuApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_can_list_products(): void
    {
        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data',
                'meta',
            ]);
    }

    public function test_can_list_services(): void
    {
        $response = $this->getJson('/api/services');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data',
                'total',
            ]);
    }

    public function test_can_login_with_seeded_credentials(): void
    {
        $response = $this->postJson('/api/auth/login', [
            'email' => 'admin@bengkelku.com',
            'password' => 'admin123',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.is_admin', true)
            ->assertJsonStructure(['data' => ['token', 'user']]);
    }

    public function test_can_register_new_user(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Doni Siregar',
            'email' => 'doni@gmail.com',
            'phone' => '081299887766',
            'password' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.user.loyalty_points', 100);
    }

    public function test_can_validate_promo_code(): void
    {
        $response = $this->postJson('/api/promo/check', [
            'code' => 'BENGKEL10',
            'subtotal' => 200000,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.discount', 20000);
    }

    public function test_can_create_service_booking(): void
    {
        $service = Service::first();

        $response = $this->postJson('/api/bookings', [
            'service_id' => $service->id,
            'booking_date' => now()->addDays(2)->format('Y-m-d'),
            'time_slot' => '09:00 - 10:30',
            'vehicle_info' => 'Honda Jazz 2019 (B 9999 XYZ)',
            'notes' => 'Ganti oli dan filter',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.service.id', $service->id);
    }

    public function test_can_create_order_and_decrement_stock(): void
    {
        $product = Product::first();
        $initialStock = $product->stock;

        $response = $this->postJson('/api/orders', [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                ],
            ],
            'shipping_method' => 'Antar ke Lokasi',
            'shipping_cost' => 15000,
            'payment_method' => 'Bayar di Tempat (COD)',
            'shipping_address' => 'Jl. Tebet Raya No 10',
            'notes' => 'Antar cepat ya',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success');

        $this->assertEquals($initialStock - 2, $product->fresh()->stock);
    }

    public function test_admin_can_access_stats(): void
    {
        $admin = User::where('email', 'admin@bengkelku.com')->first();

        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/admin/stats');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'data' => [
                    'total_products',
                    'total_services',
                    'total_orders',
                    'total_bookings',
                    'total_revenue',
                ],
            ]);
    }

    public function test_authenticated_user_can_logout_and_revoke_token(): void
    {
        $loginResponse = $this->postJson('/api/auth/login', [
            'email' => 'admin@bengkelku.com',
            'password' => 'admin123',
        ]);

        $token = $loginResponse->json('data.token');
        $this->assertNotEmpty($token);

        $logoutResponse = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/auth/logout');

        $logoutResponse->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_home_page_includes_logout_controls(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('handleLogout()', false)
            ->assertSee('nav-logout-btn', false)
            ->assertSee('portal-logout-btn', false)
            ->assertSee('admin-logout-btn', false);
    }
}
