<?php

declare(strict_types=1);

namespace App\Infrastructure\Auth\OAuth;

final class GoogleUser
{
    public function __construct(
        public readonly string $id,
        public readonly string $email,
        public readonly string $name,
        public readonly string $picture = ''
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id:      $data['sub']     ?? $data['id'] ?? '',
            email:   $data['email']   ?? '',
            name:    $data['name']    ?? '',
            picture: $data['picture'] ?? ''
        );
    }
}
