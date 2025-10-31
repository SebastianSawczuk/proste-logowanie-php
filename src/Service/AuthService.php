<?php
declare(strict_types=1);

namespace Service;

use Repository\UserRepository;
use Security\SessionManager;

class AuthService
{
    private UserRepository $repo;
    private SessionManager $session;

    public function __construct(UserRepository $repo, SessionManager $session)
    {
        $this->repo = $repo;
        $this->session = $session;
    }

    public function attemptLogin(string $username, string $password): bool
    {
        $hash = $this->repo->findPasswordHashByUsername($username);
        if ($hash && password_verify($password, $hash)) {
            $this->session->login($username);
            return true;
        }
        return false;
    }
}
