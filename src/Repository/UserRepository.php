<?php
declare(strict_types=1);

namespace Repository;

class UserRepository
{
    private array $users;

    public function __construct(array $users)
    {
        $this->users = $users;
    }

    public function findPasswordHashByUsername(string $username): ?string
    {
        return $this->users[$username] ?? null;
    }
}
