<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DtiSsoController extends Controller
{
    public function redirectToInPortal()
    {
        $inUrl = rtrim((string) config('services.in_portal.url', 'https://in.instituthijauindonesia.or.id'), '/');
        return redirect()->away($inUrl . '/sso/launch/dti');
    }

    public function callback(Request $request)
    {
        $token = trim((string) $request->query('token', ''));
        if (strlen($token) !== 64) {
            abort(403, 'Token SSO tidak valid.');
        }

        $apiUrl = rtrim((string) config('services.in_portal.api_url', 'https://in.instituthijauindonesia.or.id/api'), '/');
        $apiKey = (string) config('services.in_portal.api_key', '');
        $allowedEmail = strtolower((string) config('services.in_portal.admin_email', 'dti@instituthijauindonesia.or.id'));

        try {
            $resp = Http::when(app()->isLocal(), fn ($http) => $http->withoutVerifying())
                ->timeout(10)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'X-IN-API-KEY' => $apiKey,
                ])
                ->post($apiUrl . '/sso/validate', ['token' => $token]);

            if (!$resp->successful()) {
                abort(403, 'Token SSO IN Portal tidak valid atau sudah kedaluwarsa.');
            }

            $data = $resp->json();
            $portalUser = $data['data']['user'] ?? $data['user'] ?? null;
            $email = Str::lower(trim((string) ($portalUser['email'] ?? '')));

            if ($email !== $allowedEmail) {
                abort(403, 'Akses CMS DTI hanya diizinkan untuk akun ' . $allowedEmail);
            }

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => (string) ($portalUser['name'] ?? 'Digital Technology & Innovation'),
                    'password' => Hash::make(Str::random(32)),
                    'email_verified_at' => now(),
                ]
            );

            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->route('dti.admin.index');
        } catch (\Throwable $e) {
            abort(403, 'Gagal memverifikasi akses SSO DTI.');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dti.home');
    }
}
