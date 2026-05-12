<?php

namespace App\Http\Controllers;

use App\Http\Request;
use App\Http\ResponseJson;
use App\Security\OAuthService;
use Doctrine\ORM\EntityManagerInterface;
use Throwable;

class OAuthController
{
    protected Request $request;
    protected OAuthService $oauthService;

    public function __construct(Request $request, EntityManagerInterface $em)
    {
        $this->request = $request;
        $this->oauthService = new OAuthService($em->getConnection());
    }

    public function token()
    {
        try {
            $body = $this->request->getBody();

            $grantType = (string) ($body['grant_type'] ?? '');
            $clientId = (string) ($body['client_id'] ?? '');
            $clientSecret = (string) ($body['client_secret'] ?? '');

            if ($grantType !== 'client_credentials') {
                (new ResponseJson(400, ['error' => 'unsupported_grant_type']))->send();
                return;
            }

            if ($clientId === '' || $clientSecret === '') {
                (new ResponseJson(400, ['error' => 'invalid_client']))->send();
                return;
            }

            $token = $this->oauthService->issueClientCredentialsToken($clientId, $clientSecret);

            if ($token === null) {
                (new ResponseJson(401, ['error' => 'invalid_client']))->send();
                return;
            }

            (new ResponseJson(200, [
                'token_type' => 'Bearer',
                'access_token' => $token['access_token'],
                'expires_in' => $token['expires_in']
            ]))->send();
        } catch (Throwable $e) {
            error_log('OAuth token error: ' . $e->getMessage());
            (new ResponseJson(500, ['error' => 'server_error']))->send();
        }
    }
}
