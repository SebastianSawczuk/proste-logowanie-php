<?php
require __DIR__ . '/../bootstrap.php';

use Security\SessionManager;

$session = new SessionManager();
$session->logout();
header('Location: index.php');
exit;
