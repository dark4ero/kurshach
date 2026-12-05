<?php
require_once __DIR__ . '/../inc/db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $login = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    $st = db()->prepare('SELECT * FROM users WHERE username=? AND is_active=1');
    $st->execute([$login]);
    $u = $st->fetch();
    if ($u && password_verify($pass, $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$u['id'], 'username' => $u['username'], 'full_name' => $u['full_name'], 'role' => $u['role']];
        header('Location: /admin/index.php');
        exit;
    }
    $err = 'Неверный логин или пароль.';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Вход в админ-панель — Photo | In Focus</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body style="background:var(--bg-alt);padding:48px 16px">
<div class="container" style="max-width:420px">
  <form class="form-box" method="post">
    <h1>Вход для сотрудников</h1>
    <?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <div class="field"><label for="username">Логин</label><input id="username" name="username" required></div>
    <div class="field"><label for="password">Пароль</label><input id="password" name="password" type="password" required></div>
    <button class="btn" type="submit">Войти</button>
    <p class="meta"><a href="/index.php">← Вернуться на публичный сайт</a></p>
  </form>
</div>
</body>
</html>
