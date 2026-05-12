<?php

namespace App\Http\Controllers;

use App\Services\ApiService;

class OAuthLoginController extends Controller
{
    public function create()
    {
        return \view('oauth.login', [
            'clientId' => (string) (\session('oauth.client_id') ?? \config('services.school_api.client_id', 'school-spa-client')),
            'clientSecret' => (string) (\session('oauth.client_secret') ?? \config('services.school_api.client_secret', 'school-spa-secret')),
        ]);
    }

    public function store()
    {
        $validated = \request()->validate([
            'client_id' => 'required|string|max:100',
            'client_secret' => 'required|string|max:255',
        ]);

        // Trim whitespace from credentials
        $validated['client_id'] = trim($validated['client_id']);
        $validated['client_secret'] = trim($validated['client_secret']);

        $api = new ApiService();
        $api->setClientCredentials($validated['client_id'], $validated['client_secret']);

        if (!$api->authenticate()) {
            $error = $api->getLastError() ?? 'Credenciales inválidas. Verifica client_id y client_secret.';
            return \back()->withInput()->withErrors(['oauth' => $error]);
        }

        \session([
            'oauth.client_id' => $validated['client_id'],
            'oauth.client_secret' => $validated['client_secret'],
        ]);

        return \redirect()->intended('/students')->with('success', 'OAuth login correcto.');
    }

    public function destroy()
    {
        \session()->forget([
            'oauth.client_id',
            'oauth.client_secret',
            'oauth.access_token',
            'oauth.access_token_expires_at',
        ]);

        return \redirect('/oauth/login')->with('success', 'Sesion OAuth cerrada.');
    }
}
