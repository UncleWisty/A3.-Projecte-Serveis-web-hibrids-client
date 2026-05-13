<?php

declare(strict_types=1);

namespace App\Infrastructure\Auth\Token;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

final class TokenValidator
{
    public function __construct(
        private readonly string $secret,
        private readonly string $algo = 'HS256'
    ) {}

    /**
     * Returns the decoded payload as an array, or null if the token is invalid.
     *
     * @return array<string, mixed>|null
     */
    public function validate(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, $this->algo));
            return (array) $decoded;
        } catch (\Throwable) {
            return null;
        }
    }
}
