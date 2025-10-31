<?php
require __DIR__ . '/../bootstrap.php';

use Repository\UserRepository;
use Security\SessionManager;

$repo = new UserRepository($CREDENTIALS);
$session = new SessionManager();

$username = $session->getUsername();
require __DIR__ . '/../views/home.php';
