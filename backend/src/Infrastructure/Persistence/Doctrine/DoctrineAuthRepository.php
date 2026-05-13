<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine;

use App\Auth\Domain\AuthRepository;
use App\Auth\Domain\User;
use App\Auth\Domain\UserId;
use App\Auth\Domain\UserEmail;
use Doctrine\ORM\EntityManagerInterface;

final class DoctrineAuthRepository implements AuthRepository
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    public function findByEmail(UserEmail $email): ?User
    {
        return $this->em->getRepository(User::class)
            ->findOneBy(['email' => $email->value()]);
    }

    public function findById(UserId $id): ?User
    {
        return $this->em->find(User::class, $id->value());
    }

    public function save(User $user): void
    {
        $this->em->persist($user);
        $this->em->flush();
    }
}
