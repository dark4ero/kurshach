<?php
require_once __DIR__ . '/../inc/db.php';
require_role(['staff', 'admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $price = (int)($_POST['price'] ?? 0);
    $duration = trim($_POST['duration'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $prep = trim($_POST['prep_info'] ?? '');
    if ($name !== '') {
        if ($id > 0) {
            db()->prepare('UPDATE services SET name=?, price=?, duration=?, description=?, prep_info=? WHERE id=?')->execute([$name, $price, $duration, $desc, $prep, $id]);
            flash("Услуга #$id обновлена.");
        } else {
            db()->prepare('INSERT INTO services (name, price, duration, description, prep_info) VALUES (?, ?, ?, ?, ?)')->execute([$name, $price, $duration, $desc, $prep]);
            flash('Услуга добавлена.');
        }
    }
    header('Location: /admin/services.php');
    exit;
}

$edit = null;
if (!empty($_GET['edit'])) {
    $st = db()->prepare('SELECT * FROM services WHERE id=?');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch();
}
$services = db()->query('SELECT * FROM services ORDER BY id ASC')->fetchAll();
require __DIR__ . '/inc_nav.php';
?>
<h1 class="section-title">Управление услугами</h1>
<form class="form-box" method="post" style="margin-bottom:24px">
  <h2><?= $edit ? 'Редактировать услугу' : 'Добавить услугу' ?></h2>
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
  <div class="grid-2">
    <div class="field"><label for="name">Наименование *</label><input id="name" name="name" value="<?= e($edit['name'] ?? '') ?>" required></div>
    <div class="field"><label for="price">Стоимость (₽) *</label><input id="price" name="price" type="number" value="<?= (int)($edit['price'] ?? 0) ?>" required></div>
    <div class="field"><label for="duration">Длительность *</label><input id="duration" name="duration" value="<?= e($edit['duration'] ?? '') ?>" required></div>
  </div>
  <div class="field"><label for="description">Описание</label><textarea id="description" name="description"><?= e($edit['description'] ?? '') ?></textarea></div>
  <div class="field"><label for="prep_info">Рекомендации по подготовке</label><textarea id="prep_info" name="prep_info"><?= e($edit['prep_info'] ?? '') ?></textarea></div>
  <button class="btn" type="submit" style="align-self:start">Сохранить</button>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>ID</th><th>Наименование</th><th>Цена</th><th>Длительность</th><th>Обновлено</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($services as $s): ?>
        <tr>
          <td>#<?= (int)$s['id'] ?></td>
          <td><?= e($s['name']) ?></td>
          <td><?= number_format((int)$s['price'], 0, '', ' ') ?> ₽</td>
          <td><?= e($s['duration']) ?></td>
          <td><?= e($s['updated_at']) ?></td>
          <td><a class="btn btn-sm btn-outline" href="/admin/services.php?edit=<?= (int)$s['id'] ?>">Ред.</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</main></body></html>
