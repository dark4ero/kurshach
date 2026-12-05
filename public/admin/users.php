<?php
require_once __DIR__ . '/../inc/db.php';
require_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'add_user') {
        $un = trim($_POST['username'] ?? '');
        $fn = trim($_POST['full_name'] ?? '');
        $pw = $_POST['password'] ?? '';
        $role = ($_POST['role'] ?? 'staff') === 'admin' ? 'admin' : 'staff';
        if ($un && $fn && strlen($pw) >= 6) {
            db()->prepare('INSERT INTO users (username, full_name, password_hash, role) VALUES (?, ?, ?, ?)')
                ->execute([$un, $fn, password_hash($pw, PASSWORD_BCRYPT), $role]);
            flash("Пользователь $un создан.");
        } else {
            flash('Заполните все поля (пароль от 6 символов).', 'err');
        }
    } elseif ($action === 'save_settings') {
        $st = db()->prepare('REPLACE INTO settings (setting_key, setting_value) VALUES (?, ?)');
        foreach (['site_title', 'phone', 'email', 'address', 'schedule', 'payment_url'] as $k) {
            $st->execute([$k, trim($_POST[$k] ?? '')]);
        }
        flash('Настройки сохранены.');
    }
    header('Location: /admin/users.php');
    exit;
}

$users = db()->query('SELECT id, username, full_name, role, is_active, created_at FROM users ORDER BY id ASC')->fetchAll();
require __DIR__ . '/inc_nav.php';
?>
<h1 class="section-title">Учётные записи и настройки (Администратор)</h1>
<div class="grid-2" style="margin-bottom:24px">
  <form class="form-box" method="post">
    <h2>Новый пользователь</h2>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="add_user">
    <div class="field"><label>Логин</label><input name="username" required></div>
    <div class="field"><label>ФИО</label><input name="full_name" required></div>
    <div class="field"><label>Пароль (от 6 символов)</label><input name="password" type="password" required></div>
    <div class="field"><label>Роль</label><select name="role"><option value="staff">Сотрудник</option><option value="admin">Администратор</option></select></div>
    <button class="btn" type="submit">Создать учётную запись</button>
  </form>

  <form class="form-box" method="post">
    <h2>Настройки сайта</h2>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="save_settings">
    <div class="field"><label>Название</label><input name="site_title" value="<?= e(setting('site_title')) ?>"></div>
    <div class="field"><label>Телефон</label><input name="phone" value="<?= e(setting('phone')) ?>"></div>
    <div class="field"><label>Email</label><input name="email" value="<?= e(setting('email')) ?>"></div>
    <div class="field"><label>Адрес</label><input name="address" value="<?= e(setting('address')) ?>"></div>
    <div class="field"><label>График</label><input name="schedule" value="<?= e(setting('schedule')) ?>"></div>
    <div class="field"><label>URL внешнего платёжного сервиса</label><input name="payment_url" value="<?= e(setting('payment_url')) ?>"></div>
    <button class="btn" type="submit">Сохранить настройки</button>
  </form>
</div>

<div class="table-wrap">
  <table>
    <thead><tr><th>ID</th><th>Логин</th><th>ФИО</th><th>Роль</th><th>Создан</th></tr></thead>
    <tbody>
      <?php foreach ($users as $row): ?>
        <tr>
          <td>#<?= (int)$row['id'] ?></td>
          <td><?= e($row['username']) ?></td>
          <td><?= e($row['full_name']) ?></td>
          <td><?= $row['role']==='admin'?'Администратор':($row['role']==='staff'?'Сотрудник':'Клиент') ?></td>
          <td><?= e($row['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</main></body></html>
