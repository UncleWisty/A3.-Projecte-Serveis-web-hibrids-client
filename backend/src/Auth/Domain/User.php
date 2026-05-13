<?php

declare(strict_types=1);

namespace App\Auth\Domain;

use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\Table;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Column;

#[Entity]
#[Table(name: 'auth_users')]
class User
{
    #[Id]
    #[Column(type: 'string', length: 36)]
    private string $id;

    #[Column(type: 'string', unique: true)]
    private string $email;

    #[Column(type: 'string', nullable: true)]
    private ?string $password;

    #[Column(type: 'string', length: 20)]
    private string $role;

    #[Column(name: 'google_id', type: 'string', nullable: true)]
    private ?string $googleId;

    #[Column(name: 'name', type: 'string', nullable: true)]
    private ?string $name;

    public function __construct(
        UserId $id,
        UserEmail $email,
        UserRole $role,
        ?HashedPassword $password = null,
        ?string $googleId = null,
        ?string $name = null
    ) {
        $this->id       = $id->value();
        $this->email    = $email->value();
        $this->role     = $role->value;
        $this->password = $password?->value();
        $this->googleId = $googleId;
        $this->name     = $name;
    }

    public function id(): UserId
    {
        return new UserId($this->id);
    }

    public function email(): UserEmail
    {
        return new UserEmail($this->email);
    }

    public function role(): UserRole
    {
        return UserRole::from($this->role);
    }

    public function hashedPassword(): ?HashedPassword
    {
        return $this->password !== null ? HashedPassword::fromHash($this->password) : null;
    }

    public function googleId(): ?string
    {
        return $this->googleId;
    }

    public function name(): ?string
    {
        return $this->name;
    }
}
