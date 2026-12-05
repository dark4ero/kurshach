<?php
require_once __DIR__ . '/inc/db.php';

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: /index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'login') {
        $un = trim($_POST['username'] ?? '');
        $pw = $_POST['password'] ?? '';
        $st = db()->prepare('SELECT * FROM users WHERE username=? AND is_active=1');
        $st->execute([$un]);
        $u = $st->fetch();
        if ($u && password_verify($pw, $u['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int)$u['id'], 'username' => $u['username'],
                'full_name' => $u['full_name'], 'contact' => $u['contact'] ?? '', 'role' => $u['role']
            ];
            flash('Добро пожаловать, ' . $u['full_name'] . '!');
            header('Location: ' . ($u['role'] === 'client' ? '/profile.php' : '/admin/index.php'));
            exit;
        }
        flash('Неверный логин или пароль.', 'err');
    } elseif ($action === 'register') {
        $un = trim($_POST['username'] ?? '');
        $fn = trim($_POST['full_name'] ?? '');
        $ct = trim($_POST['contact'] ?? '');
        $pw = $_POST['password'] ?? '';
        if (mb_strlen($un) < 3 || mb_strlen($fn) < 2 || strlen($pw) < 6) {
            flash('Логин от 3 символов, имя от 2 символов, пароль от 6 символов.', 'err');
        } else {
            $chk = db()->prepare('SELECT id FROM users WHERE username=?');
            $chk->execute([$un]);
            if ($chk->fetchColumn()) {
                flash('Этот логин уже занят.', 'err');
            } else {
                $st = db()->prepare("INSERT INTO users (username, full_name, contact, password_hash, role) VALUES (?, ?, ?, ?, 'client')");
                $st->execute([$un, $fn, $ct, password_hash($pw, PASSWORD_BCRYPT)]);
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => (int)db()->lastInsertId(), 'username' => $un, 'full_name' => $fn, 'contact' => $ct, 'role' => 'client'];
                flash('Регистрация прошла успешно!');
                header('Location: /profile.php');
                exit;
            }
        }
    }
    header('Location: /auth.php');
    exit;
}

$pageTitle = 'Вход и регистрация';
$pageCss = 'contact.css';
require __DIR__ . '/inc/header.php';
?>
<div class="container">
  <nav class="breadcrumbs" aria-label="Хлебные крошки">
    <ol class="breadcrumbs-list">
      <li class="breadcrumbs-item"><a href="/index.php" class="breadcrumbs-link">Главная</a></li>
      <li class="breadcrumbs-item"><span class="breadcrumbs-current">Вход и регистрация</span></li>
    </ol>
  </nav>

  <div class="contact-hero">
    <h1 class="contact-hero-title">Личный кабинет</h1>
    <p class="contact-hero-subtitle">Войдите или зарегистрируйтесь, чтобы отслеживать статус заявок и оставлять отзывы</p>
  </div>

  <div class="work-detail-grid">
    <form class="panel-box" method="post">
      <h2 style="font-family:'Playfair Display',serif">Вход</h2>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="login">
      <div class="field"><label for="l_user">Логин *</label><input id="l_user" name="username" required></div>
      <div class="field"><label for="l_pass">Пароль *</label><input id="l_pass" name="password" type="password" required></div>
      <button class="btn-gold" type="submit">Войти</button>
    </form>

    <form class="panel-box" method="post">
      <h2 style="font-family:'Playfair Display',serif">Регистрация</h2>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="register">
      <div class="field"><label for="r_user">Логин (от 3 символов) *</label><input id="r_user" name="username" required></div>
      <div class="field"><label for="r_name">Ваше имя *</label><input id="r_name" name="full_name" required></div>
      <div class="field"><label for="r_contact">Телефон или Email</label><input id="r_contact" name="contact"></div>
      <div class="field"><label for="r_pass">Пароль (от 6 символов) *</label><input id="r_pass" name="password" type="password" required></div>
      <button class="btn-gold" type="submit">Зарегистрироваться</button>
    </form>
  </div>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
