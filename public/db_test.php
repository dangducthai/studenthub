<?php
// Trang kiểm tra kết nối MySQL bằng PDO.
// Mở: http://localhost/laptrinhwebdemo_2026/studenthub/public/db_test.php

declare(strict_types=1);

$configFile = __DIR__ . '/../config/database.php';
if (!is_file($configFile)) {
    $configFile = __DIR__ . '/../config/database.example.php';
}
$config = require $configFile;

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$ok = false;
$message = '';
$courses = [];

try {
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $config['host'],
        $config['port'],
        $config['dbname']
    );
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $version = (string) $pdo->query('SELECT VERSION()')->fetchColumn();
    $ok = true;
    $message = 'Kết nối thành công tới CSDL "' . $config['dbname'] . '" (MySQL/MariaDB ' . $version . ').';

    $hasCourses = $pdo->query("SHOW TABLES LIKE 'courses'")->fetchColumn();
    if ($hasCourses) {
        $courses = $pdo->query('SELECT code, title, credits, capacity FROM courses ORDER BY code')->fetchAll();
    }
} catch (PDOException $ex) {
    $message = 'Kết nối thất bại: ' . $ex->getMessage();
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Kiểm tra MySQL</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="container">
    <h1>Kiểm tra kết nối MySQL</h1>
    <p class="<?= $ok ? 'success' : 'error' ?>"><?= e($message) ?></p>
    <p>PHP đang chạy phiên bản <strong><?= e(PHP_VERSION) ?></strong>.</p>

    <?php if ($courses): ?>
        <h2>Bảng courses (dữ liệu mẫu)</h2>
        <table>
            <tr><th>Mã</th><th>Tên học phần</th><th>Tín chỉ</th><th>Sĩ số</th></tr>
            <?php foreach ($courses as $c): ?>
                <tr>
                    <td><?= e($c['code']) ?></td>
                    <td><?= e($c['title']) ?></td>
                    <td><?= (int) $c['credits'] ?></td>
                    <td><?= (int) $c['capacity'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php elseif ($ok): ?>
        <p>Chưa có bảng <code>courses</code>. Hãy import <code>database/schema.sql</code> rồi <code>database/seed.sql</code> trong phpMyAdmin.</p>
    <?php else: ?>
        <p>Gợi ý: MySQL đã Start trong XAMPP chưa? Đã import <code>database/schema.sql</code> chưa (lỗi "Unknown database")? Mật khẩu root trong <code>config/database.php</code> có đúng không?</p>
    <?php endif; ?>
</main>
</body>
</html>
