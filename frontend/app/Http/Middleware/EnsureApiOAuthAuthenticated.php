<?php

namespace App\Http\Middleware;

use App\Services\ApiService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiOAuthAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verify that user has authenticated credentials in session
        if (!\session('oauth.client_id') || !\session('oauth.client_secret')) {
            return \redirect()->route('oauth.login')
                ->with('warning', 'Necesitas autenticar OAuth para continuar.');
        }

        $api = new ApiService();

        if (!$api->authenticate()) {
            return \redirect()->route('oauth.login')
                ->withErrors(['oauth' => $api->getLastError() ?? 'No se pudo autenticar contra la API.'])
                ->with('warning', 'Autenticación OAuth expirada o inválida. Intenta de nuevo.');
        }

        return $next($request);
    }
}
