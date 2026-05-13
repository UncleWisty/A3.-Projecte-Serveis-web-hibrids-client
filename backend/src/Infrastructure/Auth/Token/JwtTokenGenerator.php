<?php

declare(strict_types=1);

namespace App\Infrastructure\Auth\Token;

use App\Auth\Domain\User;
use Firebase\JWT\JWT;

final class JwtTokenGenerator
{
    public function __construct(
        private readonly string $secret,
        private readonly string $algo = 'HS256',
        private readonly int $ttl = 3600
    ) {}

    public function generate(User $user): string
    {
        $now = time();

        $payload = [
            'iss'   => 'school-api',
            'sub'   => $user->id()->value(),
            'email' => $user->email()->value(),
            'role'  => $user->role()->value,
            'iat'   => $now,
            'exp'   => $now + $this->ttl,
        ];

        return JWT::encode($payload, $this->secret, $this->algo);
    }
}
