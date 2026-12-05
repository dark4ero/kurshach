<?php
require_once __DIR__ . '/inc/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_review') {
    csrf_check();
    $u = current_user();
    if (!$u) {
        flash('Войдите или зарегистрируйтесь, чтобы оставить отзыв.', 'err');
        header('Location: /auth.php');
        exit;
    }
    $srvName = trim($_POST['service_name'] ?? '');
    $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
    $content = trim($_POST['content'] ?? '');
    if (mb_strlen($content) < 5) {
        flash('Напишите текст отзыва (не менее 5 символов).', 'err');
    } else {
        db()->prepare('INSERT INTO reviews (user_id, author_name, service_name, content, rating, is_published) VALUES (?, ?, ?, ?, ?, 1)')
            ->execute([$u['id'], $u['full_name'], $srvName, $content, $rating]);
        flash('Спасибо! Ваш отзыв опубликован.');
    }
    header('Location: /blog.php#reviews');
    exit;
}

$pageTitle = 'Публикации и блог';
$pageCss = 'blog.css';
require __DIR__ . '/inc/header.php';
$cat = trim($_GET['category'] ?? '');
$params = [];
$where = "p.status='Опубликовано'";
if ($cat !== '') { $where .= " AND p.category=?"; $params[] = $cat; }
$st = db()->prepare("SELECT p.*, w.title AS work_title FROM posts p LEFT JOIN works w ON w.id=p.work_id WHERE $where ORDER BY p.published_at DESC, p.id DESC");
$st->execute($params);
$posts = $st->fetchAll();
$reviews = db()->query("SELECT * FROM reviews WHERE is_published=1 ORDER BY id DESC")->fetchAll();
$servicesList = db()->query("SELECT name FROM services WHERE is_active=1 ORDER BY id ASC")->fetchAll(PDO::FETCH_COLUMN);
$cats = ['Блог', 'История фотосессии', 'Отчёт о деятельности'];
?>
<div class="container">
  <nav class="breadcrumbs" aria-label="Хлебные крошки">
    <ol class="breadcrumbs-list">
      <li class="breadcrumbs-item"><a href="/index.php" class="breadcrumbs-link">Главная</a></li>
      <li class="breadcrumbs-item"><span class="breadcrumbs-current">Публикации</span></li>
    </ol>
  </nav>

  <div class="blog-hero">
    <h1 class="blog-title">Блог, истории съёмок и отчёты</h1>
    <p class="blog-subtitle">Полезные советы по подготовке, истории реализованных фотосессий, отчёты о деятельности и отзывы клиентов.</p>
  </div>

  <div class="blog-categories">
    <a href="/blog.php" class="blog-category <?= $cat===''?'active':'' ?>">Все материалы</a>
    <?php foreach ($cats as $c): ?>
      <a href="/blog.php?category=<?= urlencode($c) ?>" class="blog-category <?= $cat===$c?'active':'' ?>"><?= e($c) ?></a>
    <?php endforeach; ?>
  </div>

  <div class="blog-grid">
    <?php foreach ($posts as $p): ?>
      <article class="blog-card fade-in">
        <?php if ($p['image_path']): ?>
          <div class="blog-card-img-container">
            <img class="blog-card-img" src="/<?= e($p['image_path']) ?>" alt="<?= e($p['title']) ?>">
          </div>
        <?php endif; ?>
        <div class="blog-card-content">
          <div class="blog-card-meta">
            <span class="blog-card-category"><?= e($p['category']) ?></span>
            <span><?= e($p['published_at']) ?></span>
          </div>
          <h2 class="blog-card-title"><a href="/post.php?id=<?= (int)$p['id'] ?>"><?= e($p['title']) ?></a></h2>
          <p class="blog-card-excerpt"><?= e(mb_substr($p['content'], 0, 140)) ?>...</p>
          <?php if ($p['work_id']): ?>
            <p class="meta-line" style="margin-bottom:10px">Работа: <a href="/work.php?id=<?= (int)$p['work_id'] ?>"><?= e($p['work_title']) ?></a></p>
          <?php endif; ?>
          <a href="/post.php?id=<?= (int)$p['id'] ?>" class="blog-card-link">Читать статью</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <h2 id="reviews" style="font-family:'Playfair Display',serif;font-size:2rem;text-align:center;margin:48px 0 24px">Отзывы клиентов</h2>
  <div class="blog-grid" style="margin-bottom:32px">
    <?php foreach ($reviews as $r): ?>
      <div class="panel-box">
        <strong><?= e($r['author_name']) ?></strong>
        <span class="meta-line"><?= e($r['service_name']) ?> · <?= str_repeat('★', (int)$r['rating']) ?></span>
        <p><?= e($r['content']) ?></p>
      </div>
    <?php endforeach; ?>
  </div>

  <div id="review-form" style="max-width:680px;margin:0 auto 48px">
    <?php if (current_user()): ?>
      <form class="panel-box" method="post" action="/blog.php">
        <h3 style="font-family:'Playfair Display',serif">Оставить отзыв</h3>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="add_review">
        <div class="field">
          <label for="rev_srv">Услуга</label>
          <select id="rev_srv" name="service_name">
            <?php foreach ($servicesList as $sn): ?><option value="<?= e($sn) ?>"><?= e($sn) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="rev_rating">Оценка</label>
          <select id="rev_rating" name="rating">
            <option value="5">5 ★★★★★</option><option value="4">4 ★★★★</option><option value="3">3 ★★★</option><option value="2">2 ★★</option><option value="1">1 ★</option>
          </select>
        </div>
        <div class="field">
          <label for="rev_content">Ваш отзыв *</label>
          <textarea id="rev_content" name="content" required placeholder="Поделитесь впечатлениями о фотосессии..."></textarea>
        </div>
        <button class="btn-gold" type="submit" style="align-self:start">Опубликовать отзыв</button>
      </form>
    <?php else: ?>
      <div class="panel-box" style="text-align:center">
        <p>Чтобы оставить отзыв о фотосессии, пожалуйста, войдите или зарегистрируйтесь.</p>
        <p><a class="btn-gold" href="/auth.php">Войти / Зарегистрироваться</a></p>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
