<?php

namespace App\Http\Routing;

use App\Http\Request;
use App\Http\ResponseJson;
use App\Infrastructure\Auth\Token\TokenValidator;
use Doctrine\ORM\EntityManagerInterface;

class Router
{
    private RouteCollection $routeCollection;

    function __construct(RouteCollection $routeCollection)
    {
        $this->routeCollection = $routeCollection;
    }

    function dispatch(Request $request, EntityManagerInterface $em)
    {
        if ($this->requiresAuth($request->getUri())) {
            $oauth = new \App\Security\OAuthService($em->getConnection());
            $authorization = (string) $request->getHeader('authorization');

            if (!preg_match('/^Bearer\s+(.*)$/i', $authorization, $matches)) {
                $response = new ResponseJson(401, ['error' => 'Unauthorized']);
                $response->send();
                return;
            }

            $token = trim((string) ($matches[1] ?? ''));

            // Accept either opaque client-credentials token OR a user JWT
                $oauthCfg  = require __DIR__ . '/../../../config/oauth.php';
            $validator = new TokenValidator($oauthCfg['jwt']['secret'], $oauthCfg['jwt']['algo']);
            $isValid   = $oauth->validateAccessToken($token) || $validator->validate($token) !== null;

            if (!$isValid) {
                $response = new ResponseJson(401, ['error' => 'Invalid access token']);
                $response->send();
                return;
            }
        }

        $routes = $this->routeCollection->getRoutes();
        $found = false;
        foreach ($routes as $route) {
            $params = [];
            if (
                $route['method'] === strtoupper($request->getMethod())
                && $this->matchUri($route['path'], $request->getUri(), $params)
            ) {
                $found = true;
                [$controllerClass, $action] = $route['handler'];
                $controller = new $controllerClass($request, $em);
                call_user_func_array([$controller, $action], $params);
            }
        }
        if (!$found) {
            $response = new ResponseJson(404, ['msg' => 'Route not found']);
            $response->send();
        }
    }

    private function requiresAuth(string $uri): bool
    {
        // Public routes: auth flow and token issuance
        if (str_starts_with($uri, '/auth/')) {
            return false;
        }

        if (!str_starts_with($uri, '/api/')) {
            return false;
        }

        return $uri !== '/api/oauth/token';
    }

    private function matchUri(string $routePath, string $requestUri, &$params): bool
    {
        $pattern = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $routePath);
        $pattern = "#^" . $pattern . "$#";
        if (preg_match($pattern, $requestUri, $matches)) {
            $params = array_filter($matches, fn($key) => is_string($key), ARRAY_FILTER_USE_KEY);
            return true;
        }
        return false;
    }
}
