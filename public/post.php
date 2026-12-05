<?php
require_once __DIR__ . '/inc/db.php';
$pageCss = 'blog.css';
$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare("SELECT p.*, w.title AS work_title FROM posts p LEFT JOIN works w ON w.id=p.work_id WHERE p.id=?");
$st->execute([$id]);
$post = $st->fetch();
if (!$post || ($post['status'] !== 'Опубликовано' && !current_user())) {
    http_response_code(404);
    exit('Материал не найден');
}
$pageTitle = $post['title'];
require __DIR__ . '/inc/header.php';
?>
<div class="container" style="max-width:860px;padding-bottom:48px">
  <nav class="breadcrumbs" aria-label="Хлебные крошки">
    <ol class="breadcrumbs-list">
      <li class="breadcrumbs-item"><a href="/index.php" class="breadcrumbs-link">Главная</a></li>
      <li class="breadcrumbs-item"><a href="/blog.php" class="breadcrumbs-link">Публикации</a></li>
      <li class="breadcrumbs-item"><span class="breadcrumbs-current"><?= e($post['title']) ?></span></li>
    </ol>
  </nav>
  <div class="panel-box">
    <span class="badge" style="align-self:start"><?= e($post['category']) ?></span>
    <h1 style="font-family:'Playfair Display',serif;font-size:2rem"><?= e($post['title']) ?></h1>
    <p class="meta-line">Опубликовано: <?= e($post['published_at']) ?></p>
    <?php if ($post['image_path']): ?>
      <img src="/<?= e($post['image_path']) ?>" alt="<?= e($post['title']) ?>" style="border-radius:10px;width:100%;max-height:420px;object-fit:cover">
    <?php endif; ?>
    <div style="font-size:1.05rem"><?= nl2br(e($post['content'])) ?></div>
    <div style="display:flex;gap:12px;flex-wrap:wrap">
      <?php if ($post['work_id']): ?>
        <a class="btn-gold btn-gold-outline" href="/work.php?id=<?= (int)$post['work_id'] ?>">Открыть связанную работу: <?= e($post['work_title']) ?></a>
      <?php endif; ?>
      <?php if ($post['attachment_path']): ?>
        <a class="btn-gold" href="/<?= e($post['attachment_path']) ?>" target="_blank">Скачать документ</a>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
