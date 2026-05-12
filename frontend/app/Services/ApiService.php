<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;

class ApiService
{
    private string $baseUrl;
    private string $tokenUrl;
    private string $clientId;
    private string $clientSecret;
    private ?string $accessToken = null;
    private int $accessTokenExpiresAt = 0;
    private ?string $lastError = null;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) \config('services.school_api.base_url', 'http://localhost:8000/api'), '/');
        $this->tokenUrl = (string) \config('services.school_api.token_url', 'http://localhost:8000/api/oauth/token');
        $this->clientId = (string) (\session('oauth.client_id') ?? \config('services.school_api.client_id', 'school-spa-client'));
        $this->clientSecret = (string) (\session('oauth.client_secret') ?? \config('services.school_api.client_secret', 'school-spa-secret'));
        $this->accessToken = (string) (\session('oauth.access_token') ?? '');
        if ($this->accessToken === '') {
            $this->accessToken = null;
        }
        $this->accessTokenExpiresAt = (int) (\session('oauth.access_token_expires_at') ?? 0);
    }

    public function setClientCredentials(string $clientId, string $clientSecret): void
    {
        $this->clientId = trim($clientId);
        $this->clientSecret = trim($clientSecret);
        $this->accessToken = null;
        $this->accessTokenExpiresAt = 0;

        \session()->forget(['oauth.access_token', 'oauth.access_token_expires_at']);
    }

    public function authenticate(): bool
    {
        $this->clearLastError();
        return $this->getAccessToken() !== null;
    }

    private function buildUrl(string $baseUrl, string $endpoint): string
    {
        $normalizedEndpoint = $endpoint;
        if ($normalizedEndpoint === '' || $normalizedEndpoint[0] !== '/') {
            $normalizedEndpoint = '/' . $normalizedEndpoint;
        }

        return rtrim($baseUrl, '/') . $normalizedEndpoint;
    }

    private function candidateBaseUrls(): array
    {
        // Return only the configured base URL
        // The configuration should be environment-specific:
        // - Docker: http://backend/api
        // - Local dev: http://localhost:8000/api
        return [rtrim($this->baseUrl, '/')];
    }

    private function candidateTokenUrls(): array
    {
        // Return only the configured token URL
        // The configuration should be environment-specific:
        // - Docker: http://backend/api/oauth/token
        // - Local dev: http://localhost:8000/api/oauth/token
        return [$this->tokenUrl];
    }

    private function normalizeResponse($data): array
    {
        if (!is_array($data)) {
            return [];
        }

        if (isset($data['data']) && is_array($data['data'])) {
            return $data['data'];
        }

        if (isset($data['data']) && is_object($data['data'])) {
            return [$data['data']];
        }

        if (isset($data['error'])) {
            return [];
        }

        return $data;
    }

    private function setLastErrorFromResponse(string $method, string $url, $body): void
    {
        $errorMessage = "School API {$method} failed for {$url}";

        if (is_array($body) && isset($body['error']) && is_string($body['error'])) {
            $errorMessage = $body['error'];
        }

        $this->lastError = $errorMessage;
    }

    public function getLastError(): ?string
    {
        return $this->lastError;
    }

    public function clearLastError(): void
    {
        $this->lastError = null;
    }

    public function get(string $endpoint): array
    {
        $this->clearLastError();

        foreach ($this->candidateBaseUrls() as $baseUrl) {
            try {
                $url = $this->buildUrl($baseUrl, $endpoint);
                $response = $this->sendWithAuthRetry('GET', $url);

                if ($response === null) {
                    continue;
                }

                if (!$response->successful()) {
                    $this->setLastErrorFromResponse('GET', $url, $response->json());
                    Log::warning('School API GET request failed', [
                        'url' => $url,
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);
                    continue;
                }

                return $this->normalizeResponse($response->json());
            } catch (\Exception $e) {
                $this->lastError = $e->getMessage();
                Log::warning('School API GET request exception', [
                    'url' => $this->buildUrl($baseUrl, $endpoint),
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return [];
    }

    public function post(string $endpoint, array $data): array
    {
        $this->clearLastError();

        foreach ($this->candidateBaseUrls() as $baseUrl) {
            try {
                $url = $this->buildUrl($baseUrl, $endpoint);
                $response = $this->sendWithAuthRetry('POST', $url, $data);

                if ($response === null) {
                    continue;
                }

                if (!$response->successful()) {
                    $this->setLastErrorFromResponse('POST', $url, $response->json());
                    Log::warning('School API POST request failed', [
                        'url' => $url,
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);
                    continue;
                }

                return $this->normalizeResponse($response->json());
            } catch (\Exception $e) {
                $this->lastError = $e->getMessage();
                Log::warning('School API POST request exception', [
                    'url' => $this->buildUrl($baseUrl, $endpoint),
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return [];
    }

    public function put(string $endpoint, array $data): array
    {
        $this->clearLastError();

        foreach ($this->candidateBaseUrls() as $baseUrl) {
            try {
                $url = $this->buildUrl($baseUrl, $endpoint);
                $response = $this->sendWithAuthRetry('PUT', $url, $data);

                if ($response === null) {
                    continue;
                }

                if (!$response->successful()) {
                    $this->setLastErrorFromResponse('PUT', $url, $response->json());
                    Log::warning('School API PUT request failed', [
                        'url' => $url,
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);
                    continue;
                }

                return $this->normalizeResponse($response->json());
            } catch (\Exception $e) {
                $this->lastError = $e->getMessage();
                Log::warning('School API PUT request exception', [
                    'url' => $this->buildUrl($baseUrl, $endpoint),
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return [];
    }

    public function delete(string $endpoint): array
    {
        $this->clearLastError();

        foreach ($this->candidateBaseUrls() as $baseUrl) {
            try {
                $url = $this->buildUrl($baseUrl, $endpoint);
                $response = $this->sendWithAuthRetry('DELETE', $url);

                if ($response === null) {
                    continue;
                }

                if (!$response->successful()) {
                    $this->setLastErrorFromResponse('DELETE', $url, $response->json());
                    Log::warning('School API DELETE request failed', [
                        'url' => $url,
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);
                    continue;
                }

                return $this->normalizeResponse($response->json());
            } catch (\Exception $e) {
                $this->lastError = $e->getMessage();
                Log::warning('School API DELETE request exception', [
                    'url' => $this->buildUrl($baseUrl, $endpoint),
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return [];
    }

    public function getSingle(string $endpoint)
    {
        $this->clearLastError();

        foreach ($this->candidateBaseUrls() as $baseUrl) {
            try {
                $url = $this->buildUrl($baseUrl, $endpoint);
                $response = $this->sendWithAuthRetry('GET', $url);

                if ($response === null) {
                    continue;
                }

                if (!$response->successful()) {
                    $this->setLastErrorFromResponse('GET', $url, $response->json());
                    Log::warning('School API GET(single) request failed', [
                        'url' => $url,
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);
                    continue;
                }

                $data = $response->json();

                if (is_array($data)) {
                    if (isset($data['data'])) {
                        return $data['data'];
                    }
                    if (count($data) > 0 && isset($data[0])) {
                        return $data[0];
                    }
                    return $data;
                }

                return $data;
            } catch (\Exception $e) {
                $this->lastError = $e->getMessage();
                Log::warning('School API GET(single) request exception', [
                    'url' => $this->buildUrl($baseUrl, $endpoint),
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return [];
    }

    private function httpClient()
    {
        $token = $this->getAccessToken();

        if ($token === null) {
            return Http::timeout(10);
        }

        return Http::withToken($token)->timeout(10);
    }

    private function sendWithAuthRetry(string $method, string $url, array $data = []): ?Response
    {
        $client = $this->httpClient();

        if (!$client instanceof PendingRequest) {
            return null;
        }

        $response = $this->dispatchRequest($client, $method, $url, $data);

        // If token is expired/invalid, refresh token and retry once.
        if ($response->status() === 401) {
            $this->accessToken = null;
            $this->accessTokenExpiresAt = 0;
            \session()->forget(['oauth.access_token', 'oauth.access_token_expires_at']);

            $retryClient = $this->httpClient();
            if (!$retryClient instanceof PendingRequest) {
                return $response;
            }

            $response = $this->dispatchRequest($retryClient, $method, $url, $data);
        }

        return $response;
    }

    private function dispatchRequest(PendingRequest $client, string $method, string $url, array $data = []): Response
    {
        switch (strtoupper($method)) {
            case 'POST':
                return $client->post($url, $data);
            case 'PUT':
                return $client->put($url, $data);
            case 'DELETE':
                return $client->delete($url);
            case 'GET':
            default:
                return $client->get($url);
        }
    }

    private function getAccessToken(): ?string
    {
        if ($this->accessToken !== null && time() < $this->accessTokenExpiresAt) {
            return $this->accessToken;
        }

        foreach ($this->candidateTokenUrls() as $tokenUrl) {
            try {
                $response = Http::asForm()->timeout(10)->post($tokenUrl, [
                    'grant_type' => 'client_credentials',
                    'client_id' => $this->clientId,
                    'client_secret' => $this->clientSecret,
                ]);

                if (!$response->successful()) {
                    $this->lastError = 'No se pudo autenticar contra la API.';
                    Log::warning('School API token request failed', [
                        'url' => $tokenUrl,
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);
                    continue;
                }

                $payload = $response->json();
                $accessToken = is_array($payload) ? ($payload['access_token'] ?? null) : null;
                $expiresIn = (int) (is_array($payload) ? ($payload['expires_in'] ?? 3600) : 3600);

                if (!is_string($accessToken) || $accessToken === '') {
                    $this->lastError = 'La API devolvio un token invalido.';
                    continue;
                }

                $this->accessToken = $accessToken;
                $this->accessTokenExpiresAt = time() + max($expiresIn - 30, 30);
                \session([
                    'oauth.access_token' => $this->accessToken,
                    'oauth.access_token_expires_at' => $this->accessTokenExpiresAt,
                ]);

                return $this->accessToken;
            } catch (\Exception $e) {
                $this->lastError = $e->getMessage();
                Log::warning('School API token request exception', [
                    'url' => $tokenUrl,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return null;
    }
}
