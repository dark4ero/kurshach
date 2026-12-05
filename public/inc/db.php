<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;

    $driver = getenv('DB_DRIVER') ?: 'mysql';
    if ($driver === 'sqlite') {
        $path = getenv('SQLITE_PATH') ?: dirname(__DIR__, 2) . '/demo.sqlite';
        $init = !file_exists($path);
        $pdo = new PDO('sqlite:' . $path, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON');
        if ($init) init_sqlite($pdo);
        return $pdo;
    }

    $host = getenv('DB_HOST') ?: 'db';
    $port = getenv('DB_PORT') ?: '3306';
    $name = getenv('DB_NAME') ?: 'photo_portfolio';
    $user = getenv('DB_USER') ?: 'photo_user';
    $pass = getenv('DB_PASS') ?: 'demo_pass_2026';

    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function init_sqlite(PDO $pdo): void {
    $sql = file_get_contents(dirname(__DIR__, 2) . '/docker/init.sql');
    $sql = preg_replace('/SET NAMES utf8mb4;/', '', $sql);
    $sql = preg_replace('/ENGINE=InnoDB DEFAULT CHARSET=utf8mb4/', '', $sql);
    $sql = preg_replace('/INT AUTO_INCREMENT PRIMARY KEY/', 'INTEGER PRIMARY KEY AUTOINCREMENT', $sql);
    $sql = preg_replace('/ENUM\([^)]+\)/', 'TEXT', $sql);
    $sql = preg_replace('/ON UPDATE CURRENT_TIMESTAMP/', '', $sql);
    $sql = preg_replace('/,\s*INDEX\s+\w+\s*\([^)]+\)/', '', $sql);
    $sql = str_replace('INSERT IGNORE INTO', 'INSERT OR IGNORE INTO', $sql);
    $pdo->exec($sql);
}

function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}

function csrf_check(): void {
    $t = $_POST['csrf'] ?? '';
    if (!$t || !hash_equals($_SESSION['csrf'] ?? '', $t)) {
        http_response_code(403);
        exit('Недействительный CSRF-токен');
    }
}

function flash(string $msg, string $type = 'ok'): void {
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function get_flash(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function setting(string $key, string $default = ''): string {
    static $cache = null;
    if ($cache === null) {
        $cache = db()->query('SELECT setting_key, setting_value FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    return $cache[$key] ?? $default;
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_role(array $roles = ['staff', 'admin']): array {
    $u = current_user();
    if (!$u) {
        header('Location: /admin/login.php');
        exit;
    }
    if (!in_array($u['role'], $roles, true)) {
        http_response_code(403);
        exit('Доступ запрещён');
    }
    return $u;
}

function log_status(string $type, int $entityId, ?string $old, string $new, ?int $userId): void {
    $st = db()->prepare('INSERT INTO status_history (entity_type, entity_id, old_status, new_status, user_id) VALUES (?, ?, ?, ?, ?)');
    $st->execute([$type, $entityId, $old, $new, $userId]);
}

function handle_upload(string $field, array $allowedExt, int $maxBytes = 5242880): ?string {
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Ошибка загрузки файла');
    if ($_FILES[$field]['size'] > $maxBytes) throw new RuntimeException('Файл превышает допустимый размер (5 МБ)');
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) throw new RuntimeException('Недопустимый формат файла');
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES[$field]['tmp_name']);
    $okMimes = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    if (!in_array($mime, $okMimes, true)) throw new RuntimeException('Недопустимый MIME-тип файла');
    $name = bin2hex(random_bytes(8)) . '.' . $ext;
    $dir = dirname(__DIR__) . '/uploads';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    move_uploaded_file($_FILES[$field]['tmp_name'], "$dir/$name");
    return "uploads/$name";
}

function work_statuses(): array { return ['Опубликовано', 'Черновик', 'Архив']; }
function inquiry_statuses(): array { return ['Получено', 'Обработано', 'Подтверждено', 'Завершено', 'Отклонено', 'Отменено']; }
