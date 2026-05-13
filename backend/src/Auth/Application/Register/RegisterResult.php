<?php

declare(strict_types=1);

namespace App\Auth\Application\Register;

final class RegisterResult
{
    public function __construct(
        public readonly string $userId,
        public readonly string $email,
        public readonly string $token
    ) {}
}
