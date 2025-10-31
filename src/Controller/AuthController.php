<?php
declare(strict_types=1);

namespace Controller;

use Service\AuthService;
use Security\Csrf;

class AuthController
{
    private AuthService $auth;
    private Csrf $csrf;

    public function __construct(AuthService $auth, Csrf $csrf)
    {
        $this->auth = $auth;
        $this->csrf = $csrf;
    }

    public function showLogin(?string $error = null): void
    {
        $token = $this->csrf->token();
        $err = $error ?? ($_GET['err'] ?? null);
        require __DIR__ . '/../../views/login.php';
    }

    public function handleLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: login.php');
            exit;
        }

        $csrfOk = isset($_POST['_csrf']) && $this->csrf->validate($_POST['_csrf']);
        if (!$csrfOk) {
            $this->showLogin('csrf');
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $this->showLogin('empty');
            return;
        }

        if ($this->auth->attemptLogin($username, $password)) {
            header('Location: index.php');
            exit;
        }

        $this->showLogin('bad');
    }
}
