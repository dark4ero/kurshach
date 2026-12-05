<?php
require_once file_exists('/var/www/html/inc/db.php') ? '/var/www/html/inc/db.php' : __DIR__ . '/../public/inc/db.php';
$pdo = db();
$cnt = (int)$pdo->query('SELECT COUNT(*) FROM works')->fetchColumn();
$target = 1000;
if ($cnt >= $target) {
    echo "Already has $cnt works.\n";
    exit;
}
$cats = ['Свадьбы', 'Портреты', 'Репортаж', 'Семейная'];
$tags = ['свадьба, закат', 'портрет, студия', 'репортаж, сцена', 'семья, парк'];
$pdo->beginTransaction();
$st = $pdo->prepare('INSERT INTO works (title, category, shot_date, description, tags, service_id, cover_image, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
for ($i = $cnt + 1; $i <= $target; $i++) {
    $idx = $i % 4;
    $img = 'img/portfolio/photo' . (($i % 9) + 1) . '.png';
    $date = sprintf('2026-%02d-%02d', ($i % 12) + 1, ($i % 28) + 1);
    $st->execute(["Демо-съёмка #$i", $cats[$idx], $date, "Демонстрационное описание работы #$i.", $tags[$idx], $idx + 1, $img, 'Опубликовано']);
}
$pdo->commit();
echo "Seeded up to $target works.\n";
