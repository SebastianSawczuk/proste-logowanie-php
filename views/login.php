<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <title>Logowanie</title>
</head>
<body>
  <h1>Logowanie</h1>

  <?php if (!empty($err)): ?>
    <p>
      <?php
        switch ($err) {
          case 'bad':   echo 'Nieprawidłowy login lub hasło.'; break;
          case 'empty': echo 'Uzupełnij oba pola.'; break;
          case 'csrf':  echo 'Błąd bezpieczeństwa (CSRF). Spróbuj ponownie.'; break;
          case 'not_auth': echo 'Zaloguj się, aby przejść dalej.'; break;
        }
      ?>
    </p>
  <?php endif; ?>

  <form method="post" action="login.php">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($token, ENT_QUOTES) ?>">
    <div>
      <label>Login:
        <input type="text" name="username" autofocus>
      </label>
    </div>
    <div>
      <label>Hasło:
        <input type="password" name="password">
      </label>
    </div>
    <div>
      <button type="submit">Zaloguj</button>
    </div>
  </form>
  <p><a href="index.php">Powrót</a></p>
</body>
</html>
