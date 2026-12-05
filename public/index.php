<?php
$pageTitle = 'Главная';
$pageCss = 'index.css';
require __DIR__ . '/inc/header.php';
$works = db()->query("SELECT * FROM works WHERE status='Опубликовано' ORDER BY id DESC LIMIT 6")->fetchAll();
$reviews = db()->query("SELECT * FROM reviews WHERE is_published=1 ORDER BY id DESC LIMIT 3")->fetchAll();
?>
<section class="hero-section" id="home" role="region" aria-labelledby="hero-title">
  <div class="hero-container">
    <h1 class="hero-title" id="hero-title">ФОТОГРАФ<br>ВАШИХ СОБЫТИЙ</h1>
    <div class="hero-subtitle">Съемка в Москве и по всей России</div>
    <div class="hero-description">
      Профессиональный портретный, свадебный и репортажный фотограф.
      Запечатлю самые важные моменты вашей жизни. ТОП 100 РОССИИ — вхожу в число лучших фотографов страны.
    </div>
    <div style="margin-top:28px;display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
      <a href="/portfolio.php" class="btn-gold">Смотреть портфолио</a>
      <a href="/services.php" class="btn-gold btn-gold-outline">Услуги и цены</a>
    </div>
  </div>
</section>

<section id="about" class="about-section" role="region" aria-labelledby="about-title">
  <div class="container">
    <h2 class="section-title" id="about-title">Обо мне</h2>
    <div class="about-grid">
      <div class="about-card fade-in">
        <div class="card-icon"><i class="fas fa-trophy" aria-hidden="true"></i></div>
        <h3 class="card-title">ТОП по России</h3>
        <div class="card-subtitle">Более 15 лет в фотографии</div>
        <div class="card-divider" aria-hidden="true"></div>
        <p class="card-desc">Вхожу в ТОП-100 фотографов России. Профессиональный опыт в различных жанрах фотографии. Более 250 успешно проведённых съёмок.</p>
        <div class="card-nav-links"><a href="/about.php" class="card-link">Узнать больше</a></div>
      </div>
      <div class="about-card fade-in">
        <div class="card-icon"><i class="fas fa-heart" aria-hidden="true"></i></div>
        <h3 class="card-title">Для меня фотография — смысл жизни</h3>
        <div class="card-subtitle">Превратил хобби в профессию</div>
        <div class="card-divider" aria-hidden="true"></div>
        <p class="card-desc">Начинал как любитель, затем прошёл профессиональное обучение и создал собственную студию. Снимаю свадебные истории, репортажи, мероприятия и портреты.</p>
        <div class="card-nav-links"><a href="/about.php" class="card-link">Моя история</a></div>
      </div>
      <div class="about-card fade-in">
        <div class="card-icon"><i class="fas fa-award" aria-hidden="true"></i></div>
        <h3 class="card-title">Профессионализм</h3>
        <div class="card-subtitle">Образование и опыт</div>
        <div class="card-divider" aria-hidden="true"></div>
        <p class="card-desc">Высшее художественное образование. Использую профессиональное оборудование, владею современными техниками съёмки и авторской постобработки.</p>
        <div class="card-nav-links"><a href="/services.php" class="card-link">Услуги</a></div>
      </div>
    </div>
  </div>
</section>

<section id="portfolio" class="portfolio-section" role="region" aria-labelledby="portfolio-title">
  <div class="container">
    <h2 class="section-title" id="portfolio-title">Портфолио</h2>
    <div class="portfolio-gallery">
      <?php foreach ($works as $w): ?>
        <a href="/work.php?id=<?= (int)$w['id'] ?>" class="portfolio-item fade-in">
          <img src="/<?= e($w['cover_image'] ?: 'img/portfolio/photo1.png') ?>" alt="<?= e($w['title']) ?>" class="portfolio-img">
          <div class="portfolio-overlay">
            <span class="portfolio-category"><?= e($w['category']) ?></span>
            <p class="portfolio-description"><?= e($w['title']) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="portfolio-more" style="text-align:center;margin-top:32px">
      <a href="/portfolio.php" class="btn-gold">Смотреть полное портфолио</a>
    </div>
  </div>
</section>

<section class="pages-section">
  <div class="container">
    <h2 class="section-title">Отзывы клиентов</h2>
    <div class="pages-grid">
      <?php foreach ($reviews as $r): ?>
        <div class="page-card fade-in">
          <div class="page-icon"><i class="fas fa-quote-left" aria-hidden="true"></i></div>
          <h3 class="page-title"><?= e($r['author_name']) ?></h3>
          <p class="meta-line"><?= e($r['service_name']) ?> · <?= str_repeat('★', (int)$r['rating']) ?></p>
          <p class="page-desc"><?= e($r['content']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:24px"><a href="/blog.php#review-form" class="btn-gold btn-gold-outline">Оставить отзыв</a></div>
  </div>
</section>

<section id="contact" class="contact-section" role="region" aria-labelledby="contact-title">
  <div class="container">
    <h2 class="section-title" id="contact-title">Запись на съёмку</h2>
    <div class="contact-description fade-in">
      <p>Если вы хотите сохранить важные моменты вашей жизни, я создам атмосферу, в которой вы будете чувствовать себя естественно и комфортно.</p>
    </div>
    <div class="contact-content">
      <a href="/contact.php" class="contact-button fade-in">ЗАПИСАТЬСЯ НА СЪЁМКУ</a>
      <p class="contact-note fade-in">Нажмите для связи и обсуждения деталей</p>
    </div>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
