<?php
require_once __DIR__ . '/inc/db.php';
$pageCss = 'portfolio.css';
$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare("SELECT w.*, s.name AS service_name, s.price AS service_price FROM works w LEFT JOIN services s ON s.id=w.service_id WHERE w.id=?");
$st->execute([$id]);
$work = $st->fetch();
if (!$work || ($work['status'] === 'Черновик' && !current_user())) {
    http_response_code(404);
    $pageTitle = 'Работа не найдена';
    require __DIR__ . '/inc/header.php';
    echo '<div class="container" style="padding:40px 20px"><div class="alert alert-err">Карточка работы не найдена.</div><a class="btn-gold" href="/portfolio.php">Вернуться в каталог</a></div>';
    require __DIR__ . '/inc/footer.php';
    exit;
}
$pageTitle = $work['title'];
$errors = $_SESSION['form_errors'] ?? [];
$me = current_user();
$old = $_SESSION['form_old'] ?? ['applicant_name' => $me['full_name'] ?? '', 'contact' => $me['contact'] ?? ''];
unset($_SESSION['form_errors'], $_SESSION['form_old']);
$idemKey = bin2hex(random_bytes(16));
require __DIR__ . '/inc/header.php';
?>
<div class="container">
  <nav class="breadcrumbs" aria-label="Хлебные крошки">
    <ol class="breadcrumbs-list">
      <li class="breadcrumbs-item"><a href="/index.php" class="breadcrumbs-link">Главная</a></li>
      <li class="breadcrumbs-item"><a href="/portfolio.php" class="breadcrumbs-link">Портфолио</a></li>
      <li class="breadcrumbs-item"><span class="breadcrumbs-current"><?= e($work['title']) ?></span></li>
    </ol>
  </nav>

  <div class="work-detail-grid">
    <div class="panel-box" style="padding:12px">
      <img src="/<?= e($work['cover_image'] ?: 'img/portfolio/photo1.png') ?>" alt="<?= e($work['title']) ?>" style="border-radius:10px;width:100%;max-height:480px;object-fit:cover">
    </div>
    <div class="panel-box">
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <span class="badge <?= $work['status']==='Архив'?'badge-arch':'badge-ok' ?>"><?= e($work['status']) ?></span>
        <span class="badge"><?= e($work['category']) ?></span>
      </div>
      <h1 style="font-family:'Playfair Display',serif;font-size:2rem"><?= e($work['title']) ?></h1>
      <p class="meta-line">Идентификатор карточки: #<?= (int)$work['id'] ?></p>
      <p class="meta-line">Дата съёмки: <?= $work['shot_date'] ? e($work['shot_date']) : 'сведения отсутствуют (не указана автором)' ?></p>
      <p class="meta-line">Связанная услуга: <?= $work['service_name'] ? e($work['service_name']) . ' (' . number_format((int)$work['service_price'], 0, '', ' ') . ' ₽)' : 'сведения отсутствуют' ?></p>
      <p class="meta-line">Теги: <?= $work['tags'] ? e($work['tags']) : 'не указаны' ?></p>
      <p><?= $work['description'] ? nl2br(e($work['description'])) : 'Описание для данной работы пока не добавлено.' ?></p>

      <?php if ($work['status'] === 'Архив'): ?>
        <div class="alert alert-err">Карточка находится в статусе «Архив». Подача новых заявок по ней недоступна.</div>
      <?php else: ?>
        <form method="post" action="/submit_inquiry.php" style="display:flex;flex-direction:column;gap:12px;border-top:1px solid var(--border-color);padding-top:16px">
          <h3>Оставить заявку по этой работе</h3>
          <p class="meta-line">Отправка заявки не резервирует дату автоматически — фотограф свяжется с вами для согласования.</p>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="idempotency_key" value="<?= e($idemKey) ?>">
          <input type="hidden" name="work_id" value="<?= (int)$work['id'] ?>">
          <input type="hidden" name="service_id" value="<?= (int)$work['service_id'] ?>">
          <input type="hidden" name="redirect" value="/work.php?id=<?= (int)$work['id'] ?>">
          <div class="field">
            <label for="applicant_name">Ваше имя *</label>
            <input id="applicant_name" name="applicant_name" value="<?= e($old['applicant_name'] ?? '') ?>">
            <?php if (!empty($errors['applicant_name'])): ?><span class="err-text"><?= e($errors['applicant_name']) ?></span><?php endif; ?>
          </div>
          <div class="field">
            <label for="contact">Телефон или Email *</label>
            <input id="contact" name="contact" value="<?= e($old['contact'] ?? '') ?>">
            <?php if (!empty($errors['contact'])): ?><span class="err-text"><?= e($errors['contact']) ?></span><?php endif; ?>
          </div>
          <div class="field">
            <label for="message">Комментарий / желаемая дата</label>
            <textarea id="message" name="message"><?= e($old['message'] ?? '') ?></textarea>
          </div>
          <button class="btn-gold" type="submit">Отправить заявку</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
