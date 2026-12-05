<?php
require_once __DIR__ . '/../inc/db.php';
$u = require_role(['staff', 'admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'save') {
            $id = (int)($_POST['id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $category = trim($_POST['category'] ?? '');
            $shotDate = trim($_POST['shot_date'] ?? '') ?: null;
            $desc = trim($_POST['description'] ?? '');
            $tags = trim($_POST['tags'] ?? '');
            $serviceId = (int)($_POST['service_id'] ?? 0) ?: null;
            $status = in_array($_POST['status'] ?? '', work_statuses(), true) ? $_POST['status'] : 'Черновик';
            if ($title === '' || $category === '') throw new RuntimeException('Название и категория обязательны.');
            $uploaded = handle_upload('cover_file', ['jpg', 'jpeg', 'png', 'webp']);

            if ($id > 0) {
                $old = db()->prepare('SELECT status, cover_image FROM works WHERE id=?');
                $old->execute([$id]);
                $prev = $old->fetch();
                $cover = $uploaded ?: ($prev['cover_image'] ?? '');
                $st = db()->prepare('UPDATE works SET title=?, category=?, shot_date=?, description=?, tags=?, service_id=?, cover_image=?, status=? WHERE id=?');
                $st->execute([$title, $category, $shotDate, $desc, $tags, $serviceId, $cover, $status, $id]);
                if ($prev && $prev['status'] !== $status) log_status('work', $id, $prev['status'], $status, $u['id']);
                flash("Карточка #$id обновлена.");
            } else {
                $cover = $uploaded ?: 'img/portfolio/photo1.png';
                $st = db()->prepare('INSERT INTO works (title, category, shot_date, description, tags, service_id, cover_image, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
                $st->execute([$title, $category, $shotDate, $desc, $tags, $serviceId, $cover, $status]);
                $newId = (int)db()->lastInsertId();
                log_status('work', $newId, null, $status, $u['id']);
                flash("Карточка #$newId создана.");
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            $cnt = db()->prepare('SELECT COUNT(*) FROM inquiries WHERE work_id=?');
            $cnt->execute([$id]);
            if ((int)$cnt->fetchColumn() > 0) {
                throw new RuntimeException('Нельзя удалить работу, по которой есть заявки. Переведите её в статус «Архив».');
            }
            db()->prepare('DELETE FROM works WHERE id=?')->execute([$id]);
            flash("Карточка #$id удалена.");
        }
    } catch (Throwable $e) {
        flash($e->getMessage(), 'err');
    }
    header('Location: /admin/works.php');
    exit;
}

$edit = null;
if (!empty($_GET['edit'])) {
    $st = db()->prepare('SELECT * FROM works WHERE id=?');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch();
}
$works = db()->query("SELECT w.*, s.name AS service_name FROM works w LEFT JOIN services s ON s.id=w.service_id ORDER BY w.id DESC LIMIT 50")->fetchAll();
$services = db()->query("SELECT id, name FROM services ORDER BY name")->fetchAll();
require __DIR__ . '/inc_nav.php';
?>
<h1 class="section-title">Управление портфолио</h1>

<form class="form-box" method="post" enctype="multipart/form-data" style="margin-bottom:28px">
  <h2><?= $edit ? 'Редактировать карточку #' . (int)$edit['id'] : 'Новая карточка работы' ?></h2>
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="action" value="save">
  <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
  <div class="grid-2">
    <div class="field"><label for="title">Название *</label><input id="title" name="title" value="<?= e($edit['title'] ?? '') ?>" required></div>
    <div class="field"><label for="category">Категория *</label><input id="category" name="category" value="<?= e($edit['category'] ?? '') ?>" placeholder="Свадьбы, Портреты, Репортаж..." required></div>
    <div class="field"><label for="shot_date">Дата съёмки</label><input id="shot_date" name="shot_date" type="date" value="<?= e($edit['shot_date'] ?? '') ?>"></div>
    <div class="field"><label for="service_id">Связанная услуга</label>
      <select id="service_id" name="service_id">
        <option value="">Не выбрана</option>
        <?php foreach ($services as $s): ?>
          <option value="<?= (int)$s['id'] ?>" <?= ((int)($edit['service_id'] ?? 0)===(int)$s['id'])?'selected':'' ?>><?= e($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field"><label for="tags">Теги (через запятую)</label><input id="tags" name="tags" value="<?= e($edit['tags'] ?? '') ?>"></div>
    <div class="field"><label for="status">Статус</label>
      <select id="status" name="status">
        <?php foreach (work_statuses() as $st): ?>
          <option value="<?= e($st) ?>" <?= (($edit['status'] ?? 'Опубликовано')===$st)?'selected':'' ?>><?= e($st) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="field"><label for="description">Описание</label><textarea id="description" name="description"><?= e($edit['description'] ?? '') ?></textarea></div>
  <div class="field"><label for="cover_file">Обложка (JPG/PNG/WEBP, до 5 МБ)</label><input id="cover_file" name="cover_file" type="file" accept=".jpg,.jpeg,.png,.webp"></div>
  <div style="display:flex;gap:10px">
    <button class="btn" type="submit">Сохранить</button>
    <?php if ($edit): ?><a class="btn btn-outline" href="/admin/works.php">Отмена</a><?php endif; ?>
  </div>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>ID</th><th>Название</th><th>Категория</th><th>Статус</th><th>Обновлено</th><th>Действия</th></tr></thead>
    <tbody>
      <?php foreach ($works as $w): ?>
        <tr>
          <td>#<?= (int)$w['id'] ?></td>
          <td><a href="/work.php?id=<?= (int)$w['id'] ?>" target="_blank"><?= e($w['title']) ?></a></td>
          <td><?= e($w['category']) ?></td>
          <td><span class="badge <?= $w['status']==='Опубликовано'?'badge-ok':($w['status']==='Архив'?'badge-arch':'badge-warn') ?>"><?= e($w['status']) ?></span></td>
          <td><?= e($w['updated_at']) ?></td>
          <td style="white-space:nowrap">
            <a class="btn btn-sm btn-outline" href="/admin/works.php?edit=<?= (int)$w['id'] ?>">Ред.</a>
            <form method="post" style="display:inline" onsubmit="return confirm('Удалить карточку?')">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int)$w['id'] ?>">
              <button class="btn btn-sm btn-danger" type="submit">Удалить</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</main></body></html>
