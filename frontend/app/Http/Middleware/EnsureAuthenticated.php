<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!\session('auth.jwt')) {
            return \redirect()->route('login')
                ->with('warning', 'Debes iniciar sesión para continuar.');
        }

        return $next($request);
    }
}
