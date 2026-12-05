<?php
$pageTitle = 'Услуги';
$pageCss = 'services.css';
require __DIR__ . '/inc/header.php';
$services = db()->query("SELECT * FROM services WHERE is_active=1 ORDER BY id ASC")->fetchAll();
$errors = $_SESSION['form_errors'] ?? [];
$me = current_user();
$old = $_SESSION['form_old'] ?? ['applicant_name' => $me['full_name'] ?? '', 'contact' => $me['contact'] ?? ''];
unset($_SESSION['form_errors'], $_SESSION['form_old']);
$idemKey = bin2hex(random_bytes(16));
$payUrl = setting('payment_url', '/payment.php');
?>
<div class="container">
  <nav class="breadcrumbs" aria-label="Хлебные крошки">
    <ol class="breadcrumbs-list">
      <li class="breadcrumbs-item"><a href="/index.php" class="breadcrumbs-link">Главная</a></li>
      <li class="breadcrumbs-item"><span class="breadcrumbs-current">Услуги</span></li>
    </ol>
  </nav>

  <div class="services-hero">
    <h1 class="services-title">Услуги и стоимость</h1>
    <p class="services-subtitle">Прозрачные пакеты фотосъёмки, рекомендации по подготовке и быстрая онлайн-запись.</p>
  </div>

  <div class="package-grid" style="margin-bottom:48px">
    <?php foreach ($services as $idx => $s): ?>
      <div class="package-card <?= $idx===0?'popular':'' ?> fade-in" id="service-<?= (int)$s['id'] ?>">
        <?php if ($idx===0): ?><div class="popular-badge">Популярный</div><?php endif; ?>
        <div class="package-header">
          <h2 class="package-name"><?= e($s['name']) ?></h2>
          <div class="package-price"><?= number_format((int)$s['price'], 0, '', ' ') ?> ₽</div>
          <div class="package-duration"><?= e($s['duration']) ?> · актуально на <?= e(substr((string)$s['updated_at'], 0, 10)) ?></div>
        </div>
        <div class="package-content">
          <p style="margin-bottom:12px"><?= e($s['description']) ?></p>
          <?php if ($s['prep_info']): ?><p class="meta-line" style="margin-bottom:16px"><strong>Подготовка:</strong> <?= e($s['prep_info']) ?></p><?php endif; ?>
          <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:auto">
            <a href="#booking-form" class="btn-gold btn-sm">Записаться</a>
            <a href="<?= e($payUrl) ?>?service_id=<?= (int)$s['id'] ?>" class="btn-gold btn-gold-outline btn-sm">Оплата / бронь</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="work-detail-grid">
    <div class="panel-box">
      <h2 style="font-family:'Playfair Display',serif">Порядок записи и FAQ</h2>
      <ol style="padding-left:20px">
        <li>Выберите услугу или работу в портфолио.</li>
        <li>Отправьте заявку с контактами и желаемой датой.</li>
        <li>Согласуйте детали и тайминг с фотографом.</li>
        <li>Получите готовые обработанные фотографии в согласованный срок.</li>
      </ol>
      <p><strong>Нужна ли предоплата?</strong> Предоплата вносится только после подтверждения даты сотрудником через внешний платёжный сервис.</p>
      <p><strong>Хранит ли сайт данные банковских карт?</strong> Нет, оплата проходит исключительно на стороне внешнего платёжного провайдера.</p>
    </div>

    <form class="panel-box" id="booking-form" method="post" action="/submit_inquiry.php">
      <h2 style="font-family:'Playfair Display',serif">Заявка на фотосессию</h2>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="idempotency_key" value="<?= e($idemKey) ?>">
      <input type="hidden" name="redirect" value="/services.php#booking-form">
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
        <label for="service_id">Вид услуги</label>
        <select id="service_id" name="service_id">
          <option value="">Выберите услугу</option>
          <?php foreach ($services as $s): ?>
            <option value="<?= (int)$s['id'] ?>" <?= ((int)($old['service_id'] ?? 0)===(int)$s['id'])?'selected':'' ?>><?= e($s['name']) ?> (<?= number_format((int)$s['price'], 0, '', ' ') ?> ₽)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="message">Пожелания и ориентировочная дата</label>
        <textarea id="message" name="message"><?= e($old['message'] ?? '') ?></textarea>
      </div>
      <button class="btn-gold" type="submit">Отправить заявку</button>
    </form>
  </div>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
