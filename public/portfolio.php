<?php
$pageTitle = 'Портфолио';
$pageCss = 'portfolio.css';
require __DIR__ . '/inc/header.php';

$q = trim($_GET['q'] ?? '');
$cat = trim($_GET['category'] ?? '');
$srv = (int)($_GET['service_id'] ?? 0);
$year = trim($_GET['year'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;

$where = ["w.status = 'Опубликовано'"];
$params = [];
if ($q !== '') { $where[] = "(w.title LIKE ? OR w.tags LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($cat !== '') { $where[] = "w.category = ?"; $params[] = $cat; }
if ($srv > 0) { $where[] = "w.service_id = ?"; $params[] = $srv; }
if ($year !== '') { $where[] = "w.shot_date LIKE ?"; $params[] = "$year%"; }

$sqlWhere = implode(' AND ', $where);
$cntSt = db()->prepare("SELECT COUNT(*) FROM works w WHERE $sqlWhere");
$cntSt->execute($params);
$total = (int)$cntSt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
$offset = ($page - 1) * $perPage;

$st = db()->prepare("SELECT w.*, s.name AS service_name FROM works w LEFT JOIN services s ON s.id=w.service_id WHERE $sqlWhere ORDER BY w.id DESC LIMIT $perPage OFFSET $offset");
$st->execute($params);
$works = $st->fetchAll();

$categories = db()->query("SELECT DISTINCT category FROM works WHERE status='Опубликовано' ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
$services = db()->query("SELECT id, name FROM services WHERE is_active=1 ORDER BY name")->fetchAll();
$qsBase = http_build_query(array_filter(['q' => $q, 'category' => $cat, 'service_id' => $srv ?: '', 'year' => $year]));
?>
<div class="container">
  <nav class="breadcrumbs" aria-label="Хлебные крошки">
    <ol class="breadcrumbs-list">
      <li class="breadcrumbs-item"><a href="/index.php" class="breadcrumbs-link">Главная</a></li>
      <li class="breadcrumbs-item"><span class="breadcrumbs-current">Портфолио</span></li>
    </ol>
  </nav>

  <div class="portfolio-hero">
    <h1 class="portfolio-title">Мое портфолио (<?= $total ?>)</h1>
    <p class="portfolio-subtitle">Лучшие работы в свадебной, портретной, семейной и репортажной фотографии.</p>
  </div>

  <div class="portfolio-filters">
    <a href="/portfolio.php" class="portfolio-filter <?= $cat===''?'active':'' ?>">Все работы</a>
    <?php foreach ($categories as $c): ?>
      <a href="/portfolio.php?category=<?= urlencode($c) ?>" class="portfolio-filter <?= $cat===$c?'active':'' ?>"><?= e($c) ?></a>
    <?php endforeach; ?>
  </div>

  <form class="filter-bar" method="get" action="/portfolio.php">
    <div class="field">
      <label for="q">Поиск (название, теги)</label>
      <input id="q" name="q" value="<?= e($q) ?>" placeholder="Например: свадьба, закат">
    </div>
    <div class="field">
      <label for="category">Категория</label>
      <select id="category" name="category">
        <option value="">Все категории</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= e($c) ?>" <?= $cat===$c?'selected':'' ?>><?= e($c) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="service_id">Услуга</label>
      <select id="service_id" name="service_id">
        <option value="">Все услуги</option>
        <?php foreach ($services as $s): ?>
          <option value="<?= (int)$s['id'] ?>" <?= $srv===(int)$s['id']?'selected':'' ?>><?= e($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field" style="max-width:130px">
      <label for="year">Год съёмки</label>
      <input id="year" name="year" value="<?= e($year) ?>" placeholder="2026">
    </div>
    <div style="display:flex;gap:8px">
      <button class="btn-gold" type="submit">Найти</button>
      <a class="btn-gold btn-gold-outline" href="/portfolio.php">Сбросить</a>
    </div>
  </form>

  <?php if (!$works): ?>
    <div class="alert alert-err">
      Подходящих работ не найдено. Попробуйте изменить параметры фильтрации или <a href="/portfolio.php">сбросить фильтры</a>.
    </div>
  <?php else: ?>
    <div class="portfolio-grid">
      <?php foreach ($works as $w): ?>
        <div class="portfolio-item fade-in">
          <a href="/work.php?id=<?= (int)$w['id'] ?>" class="portfolio-item-link">
            <img src="/<?= e($w['cover_image'] ?: 'img/portfolio/photo1.png') ?>" alt="<?= e($w['title']) ?>">
            <div class="portfolio-overlay">
              <span class="portfolio-category"><?= e($w['category']) ?></span>
              <h3 class="portfolio-item-title"><?= e($w['title']) ?></h3>
              <p class="portfolio-item-description"><?= $w['shot_date'] ? e($w['shot_date']) : 'Дата не указана' ?> · #<?= (int)$w['id'] ?></p>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($pages > 1): ?>
      <nav class="pagination" aria-label="Страницы каталога">
        <?php for ($i = max(1, $page - 3); $i <= min($pages, $page + 3); $i++): ?>
          <?php if ($i === $page): ?>
            <span class="current"><?= $i ?></span>
          <?php else: ?>
            <a href="/portfolio.php?<?= $qsBase ? $qsBase . '&' : '' ?>page=<?= $i ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
