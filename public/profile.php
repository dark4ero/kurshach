<?php
require_once __DIR__ . '/inc/db.php';
$u = current_user();
if (!$u) {
    header('Location: /auth.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $fn = trim($_POST['full_name'] ?? '');
    $ct = trim($_POST['contact'] ?? '');
    if (mb_strlen($fn) >= 2) {
        db()->prepare('UPDATE users SET full_name=?, contact=? WHERE id=?')->execute([$fn, $ct, $u['id']]);
        $_SESSION['user']['full_name'] = $fn;
        $_SESSION['user']['contact'] = $ct;
        flash('Профиль обновлён.');
    } else {
        flash('Имя должно содержать не менее 2 символов.', 'err');
    }
    header('Location: /profile.php');
    exit;
}

$st = db()->prepare("SELECT i.id, i.created_at, i.status, i.payment_status, i.message, w.title AS work_title, s.name AS service_name
    FROM inquiries i LEFT JOIN works w ON w.id=i.work_id LEFT JOIN services s ON s.id=i.service_id
    WHERE i.user_id=? ORDER BY i.id DESC");
$st->execute([$u['id']]);
$myInquiries = $st->fetchAll();

$pageTitle = 'Личный кабинет';
$pageCss = 'contact.css';
require __DIR__ . '/inc/header.php';
?>
<div class="container" style="padding-bottom:48px">
  <nav class="breadcrumbs" aria-label="Хлебные крошки">
    <ol class="breadcrumbs-list">
      <li class="breadcrumbs-item"><a href="/index.php" class="breadcrumbs-link">Главная</a></li>
      <li class="breadcrumbs-item"><span class="breadcrumbs-current">Личный кабинет</span></li>
    </ol>
  </nav>

  <div class="work-detail-grid">
    <form class="panel-box" method="post">
      <h2 style="font-family:'Playfair Display',serif">Настройка профиля</h2>
      <p class="meta-line">Логин: <strong><?= e($u['username']) ?></strong></p>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <div class="field"><label for="full_name">Ваше имя</label><input id="full_name" name="full_name" value="<?= e($u['full_name']) ?>" required></div>
      <div class="field"><label for="contact">Телефон или Email</label><input id="contact" name="contact" value="<?= e($u['contact'] ?? '') ?>"></div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button class="btn-gold" type="submit">Сохранить</button>
        <a class="btn-gold btn-gold-outline" href="/blog.php#review-form">Оставить отзыв</a>
        <a class="btn-gold btn-gold-outline" href="/auth.php?logout=1">Выйти</a>
      </div>
    </form>

    <div class="panel-box">
      <h2 style="font-family:'Playfair Display',serif">Мои заявки (<?= count($myInquiries) ?>)</h2>
      <?php if (!$myInquiries): ?>
        <p class="meta-line">У вас пока нет заявок. Выберите работу в <a href="/portfolio.php">портфолио</a> или услугу в разделе <a href="/services.php">услуги</a>.</p>
      <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead><tr><th># / Дата</th><th>Работа / Услуга</th><th>Статус</th><th>Оплата</th></tr></thead>
            <tbody>
              <?php foreach ($myInquiries as $inq): ?>
                <tr>
                  <td>#<?= (int)$inq['id'] ?><br><span class="meta-line"><?= e($inq['created_at']) ?></span></td>
                  <td><?= e($inq['work_title'] ?: ($inq['service_name'] ?: 'Обращение')) ?></td>
                  <td><span class="badge badge-ok"><?= e($inq['status']) ?></span></td>
                  <td><?= e($inq['payment_status']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
