<?php
require_once __DIR__ . '/../inc/db.php';
require_role(['staff', 'admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $act = $_POST['action'] ?? 'add_post';
    try {
        if ($act === 'toggle_review') {
            $rid = (int)($_POST['id'] ?? 0);
            db()->prepare('UPDATE reviews SET is_published = 1 - is_published WHERE id=?')->execute([$rid]);
            flash("Статус отзыва #$rid изменён.");
        } elseif ($act === 'delete_review') {
            $rid = (int)($_POST['id'] ?? 0);
            db()->prepare('DELETE FROM reviews WHERE id=?')->execute([$rid]);
            flash("Отзыв #$rid удалён.");
        } else {
            $title = trim($_POST['title'] ?? '');
            $cat = $_POST['category'] ?? 'Блог';
            $content = trim($_POST['content'] ?? '');
            $workId = (int)($_POST['work_id'] ?? 0) ?: null;
            $status = in_array($_POST['status'] ?? '', work_statuses(), true) ? $_POST['status'] : 'Опубликовано';
            $pubDate = trim($_POST['published_at'] ?? '') ?: date('Y-m-d');
            if ($title === '' || $content === '') throw new RuntimeException('Заголовок и текст обязательны.');
            $img = handle_upload('image_file', ['jpg', 'jpeg', 'png', 'webp']) ?: '';
            $doc = handle_upload('doc_file', ['pdf', 'doc', 'docx']) ?: '';
            db()->prepare('INSERT INTO posts (title, category, content, work_id, image_path, attachment_path, status, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
                ->execute([$title, $cat, $content, $workId, $img, $doc, $status, $pubDate]);
            flash('Публикация сохранена.');
        }
    } catch (Throwable $e) {
        flash($e->getMessage(), 'err');
    }
    header('Location: /admin/posts.php');
    exit;
}

$posts = db()->query('SELECT * FROM posts ORDER BY id DESC')->fetchAll();
$reviews = db()->query('SELECT * FROM reviews ORDER BY id DESC')->fetchAll();
$works = db()->query('SELECT id, title FROM works ORDER BY id DESC LIMIT 30')->fetchAll();
require __DIR__ . '/inc_nav.php';
?>
<h1 class="section-title">Публикации, истории и отчёты</h1>
<form class="form-box" method="post" enctype="multipart/form-data" style="margin-bottom:24px">
  <h2>Новая публикация</h2>
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <div class="grid-2">
    <div class="field"><label for="title">Заголовок *</label><input id="title" name="title" required></div>
    <div class="field"><label for="category">Категория</label>
      <select id="category" name="category">
        <option>Блог</option><option>История фотосессии</option><option>Отчёт о деятельности</option>
      </select>
    </div>
    <div class="field"><label for="published_at">Дата</label><input id="published_at" name="published_at" type="date" value="<?= date('Y-m-d') ?>"></div>
    <div class="field"><label for="work_id">Связанная работа (опционально)</label>
      <select id="work_id" name="work_id">
        <option value="">Нет</option>
        <?php foreach ($works as $w): ?><option value="<?= (int)$w['id'] ?>">#<?= (int)$w['id'] ?> <?= e($w['title']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="field"><label for="status">Статус</label>
      <select id="status" name="status"><?php foreach (work_statuses() as $s): ?><option><?= e($s) ?></option><?php endforeach; ?></select>
    </div>
    <div class="field"><label for="image_file">Изображение</label><input id="image_file" name="image_file" type="file" accept=".jpg,.jpeg,.png,.webp"></div>
    <div class="field"><label for="doc_file">Документ (PDF/DOCX)</label><input id="doc_file" name="doc_file" type="file" accept=".pdf,.doc,.docx"></div>
  </div>
  <div class="field"><label for="content">Текст материала *</label><textarea id="content" name="content" required></textarea></div>
  <button class="btn" type="submit" style="align-self:start">Опубликовать</button>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>ID</th><th>Заголовок</th><th>Категория</th><th>Дата</th><th>Статус</th></tr></thead>
    <tbody>
      <?php foreach ($posts as $p): ?>
        <tr>
          <td>#<?= (int)$p['id'] ?></td>
          <td><a href="/post.php?id=<?= (int)$p['id'] ?>" target="_blank"><?= e($p['title']) ?></a></td>
          <td><?= e($p['category']) ?></td>
          <td><?= e($p['published_at']) ?></td>
          <td><span class="badge"><?= e($p['status']) ?></span></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<h2 style="margin:28px 0 12px">Модерация отзывов</h2>
<div class="table-wrap">
  <table>
    <thead><tr><th>ID</th><th>Автор</th><th>Услуга / Оценка</th><th>Отзыв</th><th>Статус</th><th>Действия</th></tr></thead>
    <tbody>
      <?php foreach ($reviews as $r): ?>
        <tr>
          <td>#<?= (int)$r['id'] ?></td>
          <td><?= e($r['author_name']) ?></td>
          <td><?= e($r['service_name']) ?> (<?= (int)$r['rating'] ?>★)</td>
          <td><?= e($r['content']) ?></td>
          <td><span class="badge <?= $r['is_published']?'badge-ok':'badge-arch' ?>"><?= $r['is_published']?'Опубликован':'Скрыт' ?></span></td>
          <td style="white-space:nowrap">
            <form method="post" style="display:inline">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="action" value="toggle_review">
              <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <button class="btn btn-sm btn-outline" type="submit"><?= $r['is_published']?'Скрыть':'Показать' ?></button>
            </form>
            <form method="post" style="display:inline" onsubmit="return confirm('Удалить отзыв?')">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="action" value="delete_review">
              <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <button class="btn btn-sm btn-danger" type="submit">Удалить</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</main></body></html>
