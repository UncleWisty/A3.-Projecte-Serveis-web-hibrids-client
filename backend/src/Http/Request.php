<?php

namespace App\Http;

final class Request
{
    private string $method;
    private string $uri;
    private array $body;
    private array $headers;

    public function __construct()
    {
        $this->method = filter_var($_SERVER['REQUEST_METHOD']);
        $this->uri = parse_url(
            filter_var($_SERVER['REQUEST_URI']),
            PHP_URL_PATH
        );
        $this->headers = $this->resolveHeaders();
        $this->body = $this->resolveBody();
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getUri(): string
    {
        return $this->uri;
    }

    public function getBody(): array
    {
        return $this->body;
    }

    public function getHeader(string $name): ?string
    {
        $key = strtolower($name);
        return $this->headers[$key] ?? null;
    }

    public function getQueryParam(string $name): ?string
    {
        return isset($_GET[$name]) ? (string) $_GET[$name] : null;
    }

    private function resolveHeaders(): array
    {
        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (!str_starts_with($key, 'HTTP_')) {
                continue;
            }

            $normalized = strtolower(str_replace('_', '-', substr($key, 5)));
            $headers[$normalized] = $value;
        }

        if (isset($_SERVER['CONTENT_TYPE'])) {
            $headers['content-type'] = $_SERVER['CONTENT_TYPE'];
        }

        if (isset($_SERVER['AUTHORIZATION'])) {
            $headers['authorization'] = $_SERVER['AUTHORIZATION'];
        }

        if (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            $headers['authorization'] = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        }

        return $headers;
    }

    private function resolveBody(): array
    {
        $rawBody = file_get_contents('php://input');
        $contentType = strtolower((string) ($this->headers['content-type'] ?? ''));

        if (str_contains($contentType, 'application/json')) {
            return json_decode($rawBody, true) ?? [];
        }

        if (!empty($_POST)) {
            return $_POST;
        }

        parse_str($rawBody, $parsed);
        return is_array($parsed) ? $parsed : [];
    }
}
