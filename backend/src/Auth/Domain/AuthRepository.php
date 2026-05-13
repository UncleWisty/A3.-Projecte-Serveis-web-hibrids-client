<?php

declare(strict_types=1);

namespace App\Auth\Domain;

interface AuthRepository
{
    public function findByEmail(UserEmail $email): ?User;

    public function findById(UserId $id): ?User;

    public function save(User $user): void;
}
