<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function __construct(public ImageOptimizationService $imageService) {}

    /**
     * Redirect the user to Google's OAuth 2.0 consent screen.
     */
    public function redirect(Request $request): RedirectResponse
    {
        $clientId = (string) config('services.google.client_id', '');
        $clientSecret = (string) config('services.google.client_secret', '');

        if ($clientId === '' || $clientSecret === '') {
            return $this->redirectWithError($request, 'Login Google belum dikonfigurasi pada server.');
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $this->resolveRedirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    /**
     * Handle the OAuth 2.0 callback from Google and issue a Sanctum token.
     */
    public function callback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            return $this->redirectWithError($request, 'Login dengan Google dibatalkan.');
        }

        $expectedState = (string) $request->session()->pull('google_oauth_state', '');
        $receivedState = (string) $request->query('state', '');
        $code = (string) $request->query('code', '');

        if ($expectedState === '' || $receivedState === '' || ! hash_equals($expectedState, $receivedState) || $code === '') {
            return $this->redirectWithError($request, 'Sesi login Google tidak valid atau kedaluwarsa. Silakan coba lagi.');
        }

        $clientId = (string) config('services.google.client_id', '');
        $clientSecret = (string) config('services.google.client_secret', '');

        if ($clientId === '' || $clientSecret === '') {
            return $this->redirectWithError($request, 'Login Google belum dikonfigurasi pada server.');
        }

        $tokenResponse = Http::timeout(10)
            ->asForm()
            ->post('https://oauth2.googleapis.com/token', [
                'code' => $code,
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'redirect_uri' => $this->resolveRedirectUri(),
                'grant_type' => 'authorization_code',
            ]);

        $accessToken = (string) $tokenResponse->json('access_token', '');
        if (! $tokenResponse->successful() || $accessToken === '') {
            return $this->redirectWithError($request, 'Gagal memverifikasi otorisasi Google. Silakan coba lagi.');
        }

        $userInfoResponse = Http::timeout(10)
            ->withToken($accessToken)
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        $googleUser = $userInfoResponse->json();
        if (! $userInfoResponse->successful() || ! is_array($googleUser)) {
            return $this->redirectWithError($request, 'Gagal mengambil profil akun Google.');
        }

        $email = strtolower(trim((string) ($googleUser['email'] ?? '')));
        $emailVerified = (bool) ($googleUser['email_verified'] ?? false);

        if ($email === '' || ! $emailVerified) {
            return $this->redirectWithError($request, 'Email akun Google belum terverifikasi.');
        }

        $name = trim((string) ($googleUser['name'] ?? ''));
        if ($name === '') {
            $name = Str::before($email, '@');
        }

        $avatarUrl = trim((string) ($googleUser['picture'] ?? ''));
        $isNewUser = false;

        $user = User::where('email', $email)->first();

        if (! $user) {
            $isNewUser = true;
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'phone' => null,
                'password' => Hash::make(Str::random(32)),
                'avatar_url' => $avatarUrl !== '' ? $avatarUrl : $this->imageService->defaultAvatarImage(),
                'loyalty_points' => 100,
                'member_level' => 'Bronze',
                'is_admin' => false,
                'email_verified_at' => now(),
            ]);
        } else {
            if ($user->email_verified_at === null) {
                $user->email_verified_at = now();
            }

            if ((! $user->avatar_url || str_starts_with($user->avatar_url, '/images/placeholders/')) && $avatarUrl !== '') {
                $user->avatar_url = $avatarUrl;
            }

            if ($user->isDirty()) {
                $user->save();
            }
        }

        $token = $user->createToken('google_auth')->plainTextToken;

        $request->session()->flash('google_auth_payload', [
            'user' => $user->load(['addresses', 'wishlists.product'])->toArray(),
            'token' => $token,
            'message' => $isNewUser
                ? 'Pendaftaran dengan Google berhasil! Anda mendapatkan 100 poin bonus.'
                : 'Login dengan Google berhasil.',
        ]);

        return redirect()->route('home');
    }

    /**
     * Resolve the OAuth callback URL from config or the current application route.
     */
    private function resolveRedirectUri(): string
    {
        $configured = trim((string) config('services.google.redirect', ''));

        if ($configured !== '') {
            return $configured;
        }

        return route('auth.google.callback');
    }

    /**
     * Redirect home with an error message flashed for the frontend toast.
     */
    private function redirectWithError(Request $request, string $message): RedirectResponse
    {
        $request->session()->flash('google_auth_error', $message);

        return redirect()->route('home');
    }
}
