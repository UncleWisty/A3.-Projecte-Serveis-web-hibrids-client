<?php

declare(strict_types=1);

namespace App\Auth\Application\Register;

final class RegisterCommand
{
    public function __construct(
        public readonly string $email,
        public readonly string $password,
        public readonly string $role = 'STUDENT'
    ) {}
}
