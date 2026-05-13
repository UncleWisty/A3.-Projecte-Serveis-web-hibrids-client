<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * GET /login — muestra la pantalla de login o redirige al home si ya hay sesión.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (\session('auth.jwt')) {
            return \redirect()->intended('/');
        }

        $googleLoginUrl = rtrim(
            (string) \config('services.school_api.backend_public_url', 'http://localhost:8000'),
            '/'
        ) . '/auth/login';

        return \view('auth.login', compact('googleLoginUrl'));
    }

    /**
     * GET /auth/callback — recibe el JWT emitido por el backend tras Google OAuth.
     */
    public function handleCallback(Request $request): RedirectResponse
    {
        $token = $request->query('token');

        if (!is_string($token) || trim($token) === '') {
            return \redirect()->route('login')
                ->withErrors(['auth' => 'No se recibió token de autenticación. Inténtalo de nuevo.']);
        }

        // Decodificar el payload del JWT (el backend ya lo verificó; no repetimos la firma aquí)
        $parts   = explode('.', $token);
        $payload = [];
        if (isset($parts[1])) {
            $decoded = base64_decode(strtr($parts[1], '-_', '+/'), true);
            if ($decoded !== false) {
                $payload = json_decode($decoded, true) ?? [];
            }
        }

        \session([
            'auth.jwt'        => $token,
            'auth.user.email' => $payload['email'] ?? '',
            'auth.user.name'  => $payload['name']  ?? ($payload['email'] ?? 'Usuario'),
        ]);

        return \redirect()->intended('/');
    }

    /**
     * POST /logout — cierra la sesión del usuario.
     */
    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['auth.jwt', 'auth.user.email', 'auth.user.name']);

        return \redirect()->route('login')
            ->with('success', 'Sesión cerrada correctamente.');
    }
}
