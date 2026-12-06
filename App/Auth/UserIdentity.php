<?php
namespace App\Auth;

use Framework\Core\IIdentity;

class UserIdentity implements IIdentity
{
    public function __construct(
        private int $id,
        private string $name,
        private string $role
    ) {}

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getRole(): string { return $this->role; }
    public function isAdmin(): bool { return $this->role === 'admin'; }
}
