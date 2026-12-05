<?php
require_once __DIR__ . '/../inc/db.php';
$u = require_role(['staff', 'admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $status = in_array($_POST['status'] ?? '', inquiry_statuses(), true) ? $_POST['status'] : 'Получено';
    $comment = trim($_POST['internal_comment'] ?? '');
    $payStatus = trim($_POST['payment_status'] ?? 'Не оплачено');

    $old = db()->prepare('SELECT status FROM inquiries WHERE id=?');
    $old->execute([$id]);
    $prev = $old->fetchColumn();
    if ($prev !== false) {
        $st = db()->prepare('UPDATE inquiries SET status=?, internal_comment=?, payment_status=? WHERE id=?');
        $st->execute([$status, $comment, $payStatus, $id]);
        if ($prev !== $status) log_status('inquiry', $id, $prev, $status, $u['id']);
        flash("Заявка #$id обновлена.");
    }
    header('Location: /admin/inquiries.php');
    exit;
}

$inquiries = db()->query("SELECT i.*, w.title AS work_title, s.name AS service_name FROM inquiries i LEFT JOIN works w ON w.id=i.work_id LEFT JOIN services s ON s.id=i.service_id ORDER BY i.id DESC")->fetchAll();
require __DIR__ . '/inc_nav.php';
?>
<h1 class="section-title">Обработка заявок и обращений</h1>
<div class="table-wrap">
  <table>
    <thead><tr><th>ID / Дата</th><th>Заявитель и контакт</th><th>Работа / Услуга</th><th>Сообщение</th><th>Обработка (статус и внутренний комментарий)</th></tr></thead>
    <tbody>
      <?php foreach ($inquiries as $inq): ?>
        <tr>
          <td>#<?= (int)$inq['id'] ?><br><span class="meta"><?= e($inq['created_at']) ?></span></td>
          <td><strong><?= e($inq['applicant_name']) ?></strong><br><?= e($inq['contact']) ?></td>
          <td>
            <?= $inq['work_id'] ? 'Работа #' . (int)$inq['work_id'] . ': ' . e($inq['work_title']) . '<br>' : '' ?>
            <?= $inq['service_name'] ? 'Услуга: ' . e($inq['service_name']) : '—' ?>
          </td>
          <td><?= nl2br(e($inq['message'])) ?></td>
          <td>
            <form method="post" style="display:flex;flex-direction:column;gap:6px;min-width:240px">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$inq['id'] ?>">
              <select name="status">
                <?php foreach (inquiry_statuses() as $st): ?>
                  <option value="<?= e($st) ?>" <?= $inq['status']===$st?'selected':'' ?>><?= e($st) ?></option>
                <?php endforeach; ?>
              </select>
              <select name="payment_status">
                <?php foreach (['Не оплачено', 'Ожидает подтверждения', 'Оплачено'] as $ps): ?>
                  <option value="<?= e($ps) ?>" <?= $inq['payment_status']===$ps?'selected':'' ?>>Оплата: <?= e($ps) ?></option>
                <?php endforeach; ?>
              </select>
              <textarea name="internal_comment" placeholder="Внутренний комментарий (скрыт от посетителей)" style="min-height:60px"><?= e($inq['internal_comment']) ?></textarea>
              <button class="btn btn-sm" type="submit">Сохранить</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</main></body></html>
