<?php
$u = require_role(['staff', 'admin']);
$cur = basename($_SERVER['PHP_SELF']);
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Админ-панель — Photo | In Focus</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header class="admin-nav">
  <div class="container nav-row" style="min-height:auto">
    <div>
      <a href="/admin/index.php" class="<?= $cur==='index.php'?'active':'' ?>">Сводка</a>
      <a href="/admin/works.php" class="<?= $cur==='works.php'?'active':'' ?>">Портфолио</a>
      <a href="/admin/inquiries.php" class="<?= $cur==='inquiries.php'?'active':'' ?>">Заявки</a>
      <a href="/admin/services.php" class="<?= $cur==='services.php'?'active':'' ?>">Услуги</a>
      <a href="/admin/posts.php" class="<?= $cur==='posts.php'?'active':'' ?>">Публикации</a>
      <?php if ($u['role'] === 'admin'): ?>
        <a href="/admin/users.php" class="<?= $cur==='users.php'?'active':'' ?>">Пользователи и настройки</a>
      <?php endif; ?>
    </div>
    <div style="font-size:.88rem">
      <?= e($u['full_name']) ?> (<?= $u['role']==='admin'?'Администратор':'Сотрудник' ?>) ·
      <a href="/index.php">На сайт</a> ·
      <a href="/admin/logout.php">Выйти</a>
    </div>
  </div>
</header>
<main class="container section">
<?php if ($flash): ?>
  <div class="alert <?= $flash['type']==='ok'?'alert-ok':'alert-err' ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>
