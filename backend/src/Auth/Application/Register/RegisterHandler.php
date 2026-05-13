<?php

declare(strict_types=1);

namespace App\Auth\Application\Register;

use App\Auth\Domain\AuthException;
use App\Auth\Domain\AuthRepository;
use App\Auth\Domain\HashedPassword;
use App\Auth\Domain\User;
use App\Auth\Domain\UserEmail;
use App\Auth\Domain\UserId;
use App\Auth\Domain\UserRole;
use App\Infrastructure\Auth\Token\JwtTokenGenerator;

final class RegisterHandler
{
    public function __construct(
        private readonly AuthRepository $authRepository,
        private readonly JwtTokenGenerator $jwtTokenGenerator
    ) {}

    public function handle(RegisterCommand $command): RegisterResult
    {
        $email = new UserEmail($command->email);

        if ($this->authRepository->findByEmail($email) !== null) {
            throw AuthException::userAlreadyExists($command->email);
        }

        $user = new User(
            UserId::generate(),
            $email,
            UserRole::from($command->role),
            HashedPassword::fromPlain($command->password)
        );

        $this->authRepository->save($user);

        $token = $this->jwtTokenGenerator->generate($user);

        return new RegisterResult($user->id()->value(), $user->email()->value(), $token);
    }
}
