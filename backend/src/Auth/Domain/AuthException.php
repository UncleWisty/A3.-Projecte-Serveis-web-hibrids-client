<?php

declare(strict_types=1);

namespace App\Auth\Domain;

final class AuthException extends \RuntimeException
{
    public static function invalidCredentials(): self
    {
        return new self('Invalid credentials', 401);
    }

    public static function userAlreadyExists(string $email): self
    {
        return new self("User already exists: {$email}", 409);
    }

    public static function userNotFound(string $email): self
    {
        return new self("User not found: {$email}", 404);
    }
}
