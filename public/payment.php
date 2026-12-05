<?php
$pageTitle = 'Оплата / бронирование';
$pageCss = 'services.css';
require __DIR__ . '/inc/header.php';
$sid = (int)($_GET['service_id'] ?? 0);
$srv = null;
if ($sid > 0) {
    $st = db()->prepare('SELECT * FROM services WHERE id=?');
    $st->execute([$sid]);
    $srv = $st->fetch();
}
$returned = isset($_GET['returned']);
?>
<div class="container" style="max-width:720px;padding:40px 20px 60px">
  <div class="panel-box">
    <span class="badge badge-warn" style="align-self:start">Тестовый режим внешнего платёжного сервиса</span>
    <h1 style="font-family:'Playfair Display',serif">Оплата / бронирование услуги</h1>
    <?php if ($srv): ?>
      <p><strong>Услуга:</strong> <?= e($srv['name']) ?><br><strong>Сумма:</strong> <?= number_format((int)$srv['price'], 0, '', ' ') ?> ₽</p>
    <?php else: ?>
      <p>Переход выполнен на согласованную страницу внешнего сервиса оплаты.</p>
    <?php endif; ?>

    <?php if ($returned): ?>
      <div class="alert alert-err">
        Вы вернулись со страницы оплаты. Без официального подтверждения от платёжного сервиса или сотрудника оплата <strong>не отмечается как успешная</strong>.
      </div>
    <?php else: ?>
      <p class="meta-line">Сайт не собирает и не хранит данные банковских карт. Операции с реквизитами выполняются исключительно на стороне внешнего платёжного провайдера.</p>
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a class="btn-gold" href="/payment.php?service_id=<?= $sid ?>&returned=1">Имитировать возврат со страницы оплаты</a>
        <a class="btn-gold btn-gold-outline" href="/services.php">Вернуться к услугам</a>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
