<?php
declare(strict_types=1);

namespace Security;

class Csrf
{
    private const KEY = '_csrf';

    public function token(): string
    {
        if (empty($_SESSION[self::KEY])) {
            $_SESSION[self::KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::KEY];
    }

    public function validate(string $tokenFromPost): bool
    {
        return hash_equals($_SESSION[self::KEY] ?? '', $tokenFromPost);
    }
}
