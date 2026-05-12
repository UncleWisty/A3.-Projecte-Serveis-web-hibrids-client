<?php

namespace App\Security;

use Doctrine\DBAL\Connection;

class OAuthService
{
    private Connection $connection;

    public function __construct(Connection $connection)
    {
        $this->connection = $connection;
    }

    public function issueClientCredentialsToken(string $clientId, string $clientSecret): ?array
    {
        $client = $this->connection->fetchAssociative(
            'SELECT id, secret FROM oauth_clients WHERE id = :id',
            ['id' => $clientId]
        );

        if (!$client || !hash_equals((string) $client['secret'], $clientSecret)) {
            return null;
        }

        $this->connection->executeStatement(
            'DELETE FROM oauth_access_tokens WHERE expires_at <= NOW() OR revoked = 1'
        );

        $ttl = (int) ($_ENV['OAUTH_TOKEN_TTL'] ?? 3600);
        if ($ttl <= 0) {
            $ttl = 3600;
        }

        $plainToken = bin2hex(random_bytes(48));
        $tokenHash = hash('sha256', $plainToken);

        $this->connection->insert('oauth_access_tokens', [
            'client_id' => $clientId,
            'token_hash' => $tokenHash,
            'expires_at' => gmdate('Y-m-d H:i:s', time() + $ttl),
            'revoked' => 0,
            'created_at' => gmdate('Y-m-d H:i:s')
        ]);

        return [
            'access_token' => $plainToken,
            'expires_in' => $ttl
        ];
    }

    public function validateAccessToken(string $accessToken): bool
    {
        if ($accessToken === '') {
            return false;
        }

        $tokenHash = hash('sha256', $accessToken);

        $token = $this->connection->fetchAssociative(
            'SELECT id FROM oauth_access_tokens WHERE token_hash = :token_hash AND revoked = 0 AND expires_at > NOW() LIMIT 1',
            ['token_hash' => $tokenHash]
        );

        return $token !== false;
    }
}
