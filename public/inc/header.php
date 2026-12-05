<?php
require_once __DIR__ . '/db.php';
$cur = basename($_SERVER['PHP_SELF']);
$flash = get_flash();
$siteTitle = setting('site_title', 'Photo | In Focus');
$pageTitle = isset($pageTitle) ? "$pageTitle | $siteTitle" : "$siteTitle - профессиональный фотограф в Москве";
$pageCss = $pageCss ?? 'index.css';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&family=Source+Sans+Pro:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/<?= e($pageCss) ?>">
  <link rel="stylesheet" href="/css/app.css">
</head>
<body>
<div class="main-background" aria-hidden="true"></div>
<div class="background-overlay" aria-hidden="true"></div>

<header class="header-minimal" role="banner">
  <div class="header-container">
    <a href="/index.php" class="logo">
      <i class="fas fa-camera-retro logo-icon" aria-hidden="true"></i>
      Photo<span> | </span>In Focus
    </a>
    <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Открыть меню" aria-expanded="false">
      <i class="fas fa-bars" aria-hidden="true"></i>
    </button>
    <nav class="nav-menu" id="navMenu" role="navigation" aria-label="Основное меню">
      <a href="/index.php" class="nav-link <?= $cur==='index.php'?'active':'' ?>">Главная</a>
      <a href="/blog.php" class="nav-link <?= in_array($cur,['blog.php','post.php'])?'active':'' ?>">Публикации</a>
      <a href="/about.php" class="nav-link <?= $cur==='about.php'?'active':'' ?>">Обо мне</a>
      <a href="/portfolio.php" class="nav-link <?= in_array($cur,['portfolio.php','work.php'])?'active':'' ?>">Портфолио</a>
      <a href="/services.php" class="nav-link <?= $cur==='services.php'?'active':'' ?>">Услуги</a>
      <a href="/contact.php" class="nav-link <?= $cur==='contact.php'?'active':'' ?>">Контакты</a>
      <?php $me = current_user(); if (!$me): ?>
        <a href="/auth.php" class="nav-link <?= $cur==='auth.php'?'active':'' ?>">Войти</a>
      <?php elseif ($me['role'] === 'client'): ?>
        <a href="/profile.php" class="nav-link <?= $cur==='profile.php'?'active':'' ?>">Кабинет</a>
      <?php else: ?>
        <a href="/admin/index.php" class="nav-link">Админ</a>
      <?php endif; ?>
      <button class="theme-toggle" id="themeToggle" type="button" aria-label="Переключить тему">
        <i class="fas fa-moon" aria-hidden="true"></i>
        <i class="fas fa-sun" aria-hidden="true"></i>
      </button>
    </nav>
  </div>
</header>

<div class="content-wrapper">
<?php if ($flash): ?>
  <div class="flash-wrap">
    <div class="alert <?= $flash['type']==='ok'?'alert-ok':'alert-err' ?>" role="status"><?= e($flash['msg']) ?></div>
  </div>
<?php endif; ?>
