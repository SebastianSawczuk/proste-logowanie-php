<?php
declare(strict_types=1);

ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    ini_set('session.cookie_secure', '1');
}
session_start();

spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . '/src/';
    $class = str_replace('\\', '/', $class);
    $file = $baseDir . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

$CREDENTIALS = require __DIR__ . '/config/credentials.php';
