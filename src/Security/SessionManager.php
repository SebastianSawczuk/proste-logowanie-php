<?php
declare(strict_types=1);

namespace Security;

class SessionManager
{
    private const KEY_AUTH = 'auth_user';

    public function login(string $username): void
    {
        session_regenerate_id(true);
        $_SESSION[self::KEY_AUTH] = $username;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'], $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }

    public function isAuthenticated(): bool
    {
        return isset($_SESSION[self::KEY_AUTH]);
    }

    public function getUsername(): ?string
    {
        return $_SESSION[self::KEY_AUTH] ?? null;
    }

    public function requireAuth(): void
    {
        if (!$this->isAuthenticated()) {
            header('Location: login.php?err=not_auth');
            exit;
        }
    }
}
