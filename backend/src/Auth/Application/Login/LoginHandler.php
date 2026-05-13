<?php

declare(strict_types=1);

namespace App\Auth\Application\Login;

use App\Auth\Domain\AuthException;
use App\Auth\Domain\AuthRepository;
use App\Auth\Domain\UserEmail;
use App\Infrastructure\Auth\Token\JwtTokenGenerator;

final class LoginHandler
{
    public function __construct(
        private readonly AuthRepository $authRepository,
        private readonly JwtTokenGenerator $jwtTokenGenerator
    ) {}

    public function handle(LoginCommand $command): string
    {
        $email = new UserEmail($command->email);
        $user  = $this->authRepository->findByEmail($email);

        if ($user === null) {
            throw AuthException::invalidCredentials();
        }

        $password = $user->hashedPassword();
        if ($password === null || !$password->verify($command->password)) {
            throw AuthException::invalidCredentials();
        }

        return $this->jwtTokenGenerator->generate($user);
    }
}
