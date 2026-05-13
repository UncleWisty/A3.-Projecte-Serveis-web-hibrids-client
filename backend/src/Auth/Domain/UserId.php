<?php

declare(strict_types=1);

namespace App\Auth\Domain;

use App\Domain\Shared\DomainException;

final class UserId
{
    public function __construct(private readonly string $value)
    {
        if (empty($value)) {
            throw new DomainException('UserId cannot be empty');
        }
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value();
    }

    public static function generate(): self
    {
        $data    = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

        return new self(vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4)));
    }
}
