<?php
$pageTitle = 'Обо мне';
$pageCss = 'about.css';
require __DIR__ . '/inc/header.php';
?>
<div class="container">
  <nav class="breadcrumbs" aria-label="Хлебные крошки">
    <ol class="breadcrumbs-list">
      <li class="breadcrumbs-item"><a href="/index.php" class="breadcrumbs-link">Главная</a></li>
      <li class="breadcrumbs-item"><span class="breadcrumbs-current">Обо мне</span></li>
    </ol>
  </nav>

  <div class="about-hero">
    <h1 class="about-title">Обо мне</h1>
    <p class="about-subtitle">Профессиональная фотография в Москве и по всей России</p>
  </div>

  <div class="about-content">
    <div class="about-photo fade-in">
      <img src="/img/avatar.jpg" alt="Фотограф Photo In Focus">
    </div>
    <div class="about-text fade-in">
      <h2>Photo | In Focus — история и подход</h2>
      <p>Меня зовут Дмитрий, я профессиональный фотограф с опытом более 7 лет. Специализируюсь на свадебной, портретной, семейной и репортажной фотографии.</p>
      <p>Главный принцип моей работы — естественный свет, комфорт героев в кадре и прозрачные условия сотрудничества: фиксированные сроки отдачи, понятные пакеты услуг и бережное хранение исходников.</p>
      <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:20px">
        <a href="/portfolio.php" class="btn-gold">Посмотреть портфолио</a>
        <a href="/contact.php" class="btn-gold btn-gold-outline">Связаться со мной</a>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
