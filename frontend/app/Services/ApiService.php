<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Thin HTTP client that forwards requests to the backend API
 * using the user JWT stored in session as a Bearer token.
 */
class ApiService
{
    private string $baseUrl;
    private ?string $jwt;
    private ?string $lastError = null;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            (string) \config('services.school_api.base_url', 'http://localhost:8000/api'),
            '/'
        );
        $this->jwt = \session('auth.jwt') ?: null;
    }

    public function getLastError(): ?string { return $this->lastError; }
    public function clearLastError(): void  { $this->lastError = null; }

    // --- HTTP verbs -----------------------------------------------------------

    public function get(string $path): array
    {
        $this->clearLastError();
        $url = $this->url($path);
        try {
            $response = $this->client()->get($url);
            if ($response->status() === 401) { $this->expireSession(); $this->lastError = 'Sesion expirada. Vuelve a iniciar sesion.'; return []; }
            if (!$response->successful()) { $this->extractError('GET', $url, $response->json()); Log::warning('API GET failed', ['url' => $url, 'status' => $response->status()]); return []; }
            return $this->normalizeList($response->json());
        } catch (\Exception $e) {
            $this->lastError = $e->getMessage();
            Log::warning('API GET exception', ['url' => $url, 'error' => $e->getMessage()]);
            return [];
        }
    }

    public function getSingle(string $path): mixed
    {
        $this->clearLastError();
        $url = $this->url($path);
        try {
            $response = $this->client()->get($url);
            if ($response->status() === 401) { $this->expireSession(); $this->lastError = 'Sesion expirada.'; return null; }
            if (!$response->successful()) { $this->extractError('GET', $url, $response->json()); return null; }
            $data = $response->json();
            return (is_array($data) && isset($data['data'])) ? $data['data'] : $data;
        } catch (\Exception $e) {
            $this->lastError = $e->getMessage();
            Log::warning('API GET(single) exception', ['url' => $url, 'error' => $e->getMessage()]);
            return null;
        }
    }

    public function post(string $path, array $data): array
    {
        $this->clearLastError();
        $url = $this->url($path);
        try {
            $response = $this->client()->post($url, $data);
            if ($response->status() === 401) { $this->expireSession(); $this->lastError = 'Sesion expirada.'; return []; }
            if (!$response->successful()) { $this->extractError('POST', $url, $response->json()); Log::warning('API POST failed', ['url' => $url, 'status' => $response->status(), 'body' => $response->body()]); return []; }
            return $this->normalizeList($response->json());
        } catch (\Exception $e) {
            $this->lastError = $e->getMessage();
            Log::warning('API POST exception', ['url' => $url, 'error' => $e->getMessage()]);
            return [];
        }
    }

    public function put(string $path, array $data): array
    {
        $this->clearLastError();
        $url = $this->url($path);
        try {
            $response = $this->client()->put($url, $data);
            if ($response->status() === 401) { $this->expireSession(); $this->lastError = 'Sesion expirada.'; return []; }
            if (!$response->successful()) { $this->extractError('PUT', $url, $response->json()); Log::warning('API PUT failed', ['url' => $url, 'status' => $response->status()]); return []; }
            return $this->normalizeList($response->json());
        } catch (\Exception $e) {
            $this->lastError = $e->getMessage();
            Log::warning('API PUT exception', ['url' => $url, 'error' => $e->getMessage()]);
            return [];
        }
    }

    public function delete(string $path): array
    {
        $this->clearLastError();
        $url = $this->url($path);
        try {
            $response = $this->client()->delete($url);
            if ($response->status() === 401) { $this->expireSession(); $this->lastError = 'Sesion expirada.'; return []; }
            if (!$response->successful()) { $this->extractError('DELETE', $url, $response->json()); Log::warning('API DELETE failed', ['url' => $url, 'status' => $response->status()]); return []; }
            return [];
        } catch (\Exception $e) {
            $this->lastError = $e->getMessage();
            Log::warning('API DELETE exception', ['url' => $url, 'error' => $e->getMessage()]);
            return [];
        }
    }

    // --- Private helpers -----------------------------------------------------

    private function url(string $path): string
    {
        return $this->baseUrl . '/' . ltrim($path, '/');
    }

    private function client(): PendingRequest
    {
        $client = Http::acceptJson()->timeout(10);
        if ($this->jwt !== null) {
            $client = $client->withToken($this->jwt);
        }
        return $client;
    }

    private function expireSession(): void
    {
        \session()->forget(['auth.jwt', 'auth.user.email', 'auth.user.name']);
    }

    private function extractError(string $method, string $url, mixed $body): void
    {
        $this->lastError = (is_array($body) && isset($body['error']) && is_string($body['error']))
            ? $body['error']
            : "API {$method} {$url} fallo.";
    }

    private function normalizeList(mixed $data): array
    {
        if (!is_array($data)) { return []; }
        return (isset($data['data']) && is_array($data['data'])) ? $data['data'] : $data;
    }
}
