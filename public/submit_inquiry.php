<?php
require_once __DIR__ . '/inc/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Метод не поддерживается');
}
csrf_check();

$redirect = $_POST['redirect'] ?? '/contact.php';
if (!str_starts_with($redirect, '/')) $redirect = '/contact.php';

$name = trim($_POST['applicant_name'] ?? '');
$contact = trim($_POST['contact'] ?? '');
$message = trim($_POST['message'] ?? '');
$workId = (int)($_POST['work_id'] ?? 0) ?: null;
$serviceId = (int)($_POST['service_id'] ?? 0) ?: null;
$idemKey = trim($_POST['idempotency_key'] ?? '') ?: null;

$errors = [];
if (mb_strlen($name) < 2) $errors['applicant_name'] = 'Укажите имя (не менее 2 символов).';
if (mb_strlen($contact) < 5) $errors['contact'] = 'Укажите корректный телефон или email для связи.';
if (!$workId && !$serviceId && mb_strlen($message) < 3) $errors['message'] = 'Напишите текст обращения.';

if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old'] = $_POST;
    flash('Проверьте правильность заполнения обязательных полей.', 'err');
    header("Location: $redirect");
    exit;
}

if ($workId) {
    $st = db()->prepare('SELECT status FROM works WHERE id=?');
    $st->execute([$workId]);
    $status = $st->fetchColumn();
    if (!$status || $status !== 'Опубликовано') {
        flash('Невозможно создать заявку: карточка работы находится в статусе «Архив» или недоступна.', 'err');
        header("Location: $redirect");
        exit;
    }
}

if ($idemKey) {
    $chk = db()->prepare('SELECT id FROM inquiries WHERE idempotency_key=?');
    $chk->execute([$idemKey]);
    if ($chk->fetchColumn()) {
        flash('Заявка уже была зарегистрирована ранее.', 'ok');
        header("Location: $redirect");
        exit;
    }
}

$pdo = db();
$pdo->beginTransaction();
try {
    $uid = current_user()['id'] ?? null;
    $st = $pdo->prepare('INSERT INTO inquiries (user_id, applicant_name, contact, work_id, service_id, message, status, idempotency_key) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $st->execute([$uid, $name, $contact, $workId, $serviceId, $message, 'Получено', $idemKey]);
    $newId = (int)$pdo->lastInsertId();
    log_status('inquiry', $newId, null, 'Получено', null);
    $pdo->commit();
    flash("Заявка #$newId успешно сохранена! Фотограф свяжется с вами в ближайшее время.", 'ok');
} catch (Throwable $e) {
    $pdo->rollBack();
    error_log($e->getMessage());
    flash('Произошла ошибка при сохранении заявки. Попробуйте позже.', 'err');
}
header("Location: $redirect");
