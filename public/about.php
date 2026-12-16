<?php

declare(strict_types=1);

$members = [
    ['name' => 'Đặng Đức Thái', 'role' => 'Nhóm trưởng – Kiến trúc MVC & tích hợp', 'branch' => 'feature/mvc-core'],
    ['name' => 'Nguyễn Đức Tài',  'role' => 'Cơ sở dữ liệu (ERD, SQL, Model/PDO)',     'branch' => 'feature/database'],
    ['name' => 'Nguyễn Văn Dương',  'role' => 'CRUD thực thể chính & giao diện',          'branch' => 'feature/course-crud'],
    ['name' => 'Nguyễn Tiến Dũng',  'role' => 'Đăng nhập, phân quyền, bảo mật (CSRF)',    'branch' => 'feature/auth'],
    ['name' => 'Trần Nguyên Vũ',  'role' => 'Fetch API/JSON & kiểm thử',                'branch' => 'feature/live-search'],
];

$topic = 'Hệ thống quản lý khóa học và đăng ký học phần';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giới thiệu nhóm StudentHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="container">
    <h1>Nhóm StudentHub</h1>
    <p><strong>Đề tài dự kiến:</strong> <?= e($topic) ?></p>

    <h2>Thành viên và phân công</h2>
    <table>
        <thead>
        <tr><th>#</th><th>Họ tên</th><th>Vai trò</th><th>Nhánh Git</th></tr>
        </thead>
        <tbody>
        <?php foreach ($members as $i => $member): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($member['name']) ?></td>
                <td><?= e($member['role']) ?></td>
                <td><code><?= e($member['branch']) ?></code></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <p><a href="index.php">← Về trang chủ</a></p>
</main>
</body>
</html>
