<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <title>Strona główna</title>
</head>
<body>
  <h1>Witaj<?= $username ? ', ' . htmlspecialchars($username, ENT_QUOTES) : '' ?>!</h1>
  <?php if ($username): ?>
    <p>Jesteś zalogowany.</p>
    <p><a href="logout.php">Wyloguj</a></p>
  <?php else: ?>
    <p>Nie jesteś zalogowany.</p>
    <p><a href="login.php">Zaloguj się</a></p>
  <?php endif; ?>
</body>
</html>
