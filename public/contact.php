<?php
$pageTitle = 'Контакты';
$pageCss = 'contact.css';
require __DIR__ . '/inc/header.php';
$errors = $_SESSION['form_errors'] ?? [];
$me = current_user();
$old = $_SESSION['form_old'] ?? ['applicant_name' => $me['full_name'] ?? '', 'contact' => $me['contact'] ?? ''];
unset($_SESSION['form_errors'], $_SESSION['form_old']);
$idemKey = bin2hex(random_bytes(16));
?>
<div class="container">
  <nav class="breadcrumbs" aria-label="Хлебные крошки">
    <ol class="breadcrumbs-list">
      <li class="breadcrumbs-item"><a href="/index.php" class="breadcrumbs-link">Главная</a></li>
      <li class="breadcrumbs-item"><span class="breadcrumbs-current">Контакты</span></li>
    </ol>
  </nav>

  <div class="contact-hero">
    <h1 class="contact-hero-title">Контакты и обратная связь</h1>
    <p class="contact-hero-subtitle">Свяжитесь со мной для записи на съёмку или консультации</p>
  </div>

  <div class="contact-grid" style="margin-bottom:48px">
    <div class="contact-info fade-in">
      <div class="contact-info-item">
        <div class="contact-icon"><i class="fas fa-phone"></i></div>
        <div class="contact-details"><h3>Телефон</h3><p><a class="contact-link" href="tel:<?= e(setting('phone')) ?>"><?= e(setting('phone')) ?></a></p></div>
      </div>
      <div class="contact-info-item">
        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
        <div class="contact-details"><h3>Email</h3><p><a class="contact-link" href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p></div>
      </div>
      <div class="contact-info-item">
        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
        <div class="contact-details"><h3>Адрес студии</h3><p><?= e(setting('address')) ?></p></div>
      </div>
      <div class="contact-info-item">
        <div class="contact-icon"><i class="fas fa-clock"></i></div>
        <div class="contact-details"><h3>График работы</h3><p><?= e(setting('schedule')) ?></p></div>
      </div>
    </div>

    <div class="contact-form-container fade-in">
      <form method="post" action="/submit_inquiry.php" style="display:flex;flex-direction:column;gap:14px">
        <h2 style="font-family:'Playfair Display',serif">Написать сообщение</h2>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="idempotency_key" value="<?= e($idemKey) ?>">
        <input type="hidden" name="redirect" value="/contact.php">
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
          <label for="message">Сообщение *</label>
          <textarea id="message" name="message"><?= e($old['message'] ?? '') ?></textarea>
          <?php if (!empty($errors['message'])): ?><span class="err-text"><?= e($errors['message']) ?></span><?php endif; ?>
        </div>
        <button class="btn-gold" type="submit">Отправить сообщение</button>
      </form>
    </div>
  </div>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
