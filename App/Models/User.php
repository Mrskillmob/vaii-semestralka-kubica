<?php

namespace App\Models;

use Framework\Core\Model;
use Framework\Core\IIdentity;

class User extends Model implements IIdentity
{
    protected ?int $id = null;
    protected string $name = '';
    protected string $email = '';
    protected string $password = '';
    protected string $role = 'customer';
    protected ?string $created_at = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getCreatedAt(): ?string
    {
        return $this->created_at;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setPassword(string $passwordHash): void
    {
        $this->password = $passwordHash;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->created_at = $createdAt;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
