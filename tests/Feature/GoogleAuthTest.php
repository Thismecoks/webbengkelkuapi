<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_compact_mobile_brand_and_google_auth_button(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('BENGKELKU')
            ->assertSee('whitespace-nowrap')
            ->assertSee('Lanjutkan dengan Google')
            ->assertSee(route('auth.google.redirect'));
    }

    public function test_google_redirect_flashes_error_when_not_configured(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect(route('home'))
            ->assertSessionHas('google_auth_error', 'Login Google belum dikonfigurasi pada server.');
    }

    public function test_google_redirect_sends_user_to_google_with_state(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'https://example.vercel.app/auth/google/callback',
        ]);

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');

        $this->assertStringStartsWith('https://accounts.google.com/o/oauth2/v2/auth?', $location);
        $this->assertStringContainsString('client_id=test-client-id', $location);
        $this->assertStringContainsString('redirect_uri='.urlencode('https://example.vercel.app/auth/google/callback'), $location);
        $response->assertSessionHas('google_oauth_state');
    }

    public function test_google_callback_rejects_invalid_state(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
        ]);

        $response = $this->withSession(['google_oauth_state' => 'expected-state'])
            ->get(route('auth.google.callback', [
                'state' => 'wrong-state',
                'code' => 'auth-code',
            ]));

        $response->assertRedirect(route('home'))
            ->assertSessionHas('google_auth_error');
    }

    public function test_google_callback_registers_new_user_and_flashes_sanctum_token(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'https://example.vercel.app/auth/google/callback',
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'google-access-token',
            ], 200),
            'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
                'name' => 'Fajar Google',
                'email' => 'fajar.google@example.com',
                'email_verified' => true,
                'picture' => 'https://lh3.googleusercontent.com/a/test-avatar',
            ], 200),
        ]);

        $response = $this->withSession(['google_oauth_state' => 'valid-state'])
            ->get(route('auth.google.callback', [
                'state' => 'valid-state',
                'code' => 'valid-code',
            ]));

        $response->assertRedirect(route('home'))
            ->assertSessionHas('google_auth_payload', function (array $payload): bool {
                return ($payload['user']['email'] ?? null) === 'fajar.google@example.com'
                    && ($payload['user']['loyalty_points'] ?? null) === 100
                    && ! empty($payload['token']);
            });

        $this->assertDatabaseHas('users', [
            'email' => 'fajar.google@example.com',
            'name' => 'Fajar Google',
            'loyalty_points' => 100,
            'member_level' => 'Bronze',
        ]);
    }

    public function test_google_callback_logs_in_existing_user_without_duplicate(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'https://example.vercel.app/auth/google/callback',
        ]);

        $existing = User::factory()->create([
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'loyalty_points' => 250,
            'email_verified_at' => null,
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'google-access-token',
            ], 200),
            'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
                'name' => 'Existing User Google',
                'email' => 'EXISTING@example.com',
                'email_verified' => true,
                'picture' => 'https://lh3.googleusercontent.com/a/existing',
            ], 200),
        ]);

        $response = $this->withSession(['google_oauth_state' => 'valid-state'])
            ->get(route('auth.google.callback', [
                'state' => 'valid-state',
                'code' => 'valid-code',
            ]));

        $response->assertRedirect(route('home'))
            ->assertSessionHas('google_auth_payload', function (array $payload) use ($existing): bool {
                return ($payload['user']['id'] ?? null) === $existing->id
                    && ! empty($payload['token']);
            });

        $this->assertDatabaseCount('users', 1);
        $this->assertNotNull($existing->fresh()->email_verified_at);
    }
}
