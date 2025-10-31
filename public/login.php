<?php
require __DIR__ . '/../bootstrap.php';

use Repository\UserRepository;
use Security\SessionManager;
use Security\Csrf;
use Service\AuthService;
use Controller\AuthController;

$repo = new UserRepository($CREDENTIALS);
$session = new SessionManager();
$csrf = new Csrf();
$authService = new AuthService($repo, $session);
$controller = new AuthController($authService, $csrf);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->handleLogin();
} else {
    $controller->showLogin();
}
