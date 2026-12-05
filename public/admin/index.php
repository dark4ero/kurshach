<?php
require_once __DIR__ . '/../inc/db.php';
require __DIR__ . '/inc_nav.php';
$cntWorks = (int)db()->query('SELECT COUNT(*) FROM works')->fetchColumn();
$cntNewInq = (int)db()->query("SELECT COUNT(*) FROM inquiries WHERE status='Получено'")->fetchColumn();
$cntAllInq = (int)db()->query('SELECT COUNT(*) FROM inquiries')->fetchColumn();
$cntPosts = (int)db()->query('SELECT COUNT(*) FROM posts')->fetchColumn();
$history = db()->query("SELECT h.*, u.full_name FROM status_history h LEFT JOIN users u ON u.id=h.user_id ORDER BY h.id DESC LIMIT 12")->fetchAll();
?>
<h1 class="section-title">Панель управления</h1>
<div class="grid" style="margin-bottom:28px">
  <div class="card"><div class="card-body"><span class="meta">Работ в портфолио</span><strong style="font-size:2rem"><?= $cntWorks ?></strong><a href="/admin/works.php">Управлять →</a></div></div>
  <div class="card"><div class="card-body"><span class="meta">Новых заявок</span><strong style="font-size:2rem;color:var(--gold-dark)"><?= $cntNewInq ?></strong><a href="/admin/inquiries.php">Обработать →</a></div></div>
  <div class="card"><div class="card-body"><span class="meta">Всего заявок</span><strong style="font-size:2rem"><?= $cntAllInq ?></strong><a href="/admin/inquiries.php">Список →</a></div></div>
  <div class="card"><div class="card-body"><span class="meta">Публикаций</span><strong style="font-size:2rem"><?= $cntPosts ?></strong><a href="/admin/posts.php">Перейти →</a></div></div>
</div>

<h2 style="margin-bottom:12px">Журнал изменений статусов</h2>
<div class="table-wrap">
  <table>
    <thead><tr><th>Время</th><th>Объект</th><th>Было</th><th>Стало</th><th>Пользователь</th></tr></thead>
    <tbody>
      <?php foreach ($history as $h): ?>
        <tr>
          <td><?= e($h['changed_at']) ?></td>
          <td><?= $h['entity_type']==='work'?'Работа':'Заявка' ?> #<?= (int)$h['entity_id'] ?></td>
          <td><?= e($h['old_status'] ?: '—') ?></td>
          <td><span class="badge"><?= e($h['new_status']) ?></span></td>
          <td><?= e($h['full_name'] ?: 'Посетитель / Система') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</main></body></html>
