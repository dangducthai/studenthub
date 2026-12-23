<?php

declare(strict_types=1);

$members = [
    ['name' => 'Đặng Đức Thái', 'role' => 'Nhóm trưởng, tích hợp và README', 'branch' => 'feature/b03-thai'],
    ['name' => 'Nguyễn Đức Tài', 'role' => 'Wireframe và giao diện form', 'branch' => 'feature/b03-tai'],
    ['name' => 'Nguyễn Văn Dương', 'role' => 'Danh sách form, validation và quy tắc nghiệp vụ', 'branch' => 'feature/b03-duong'],
    ['name' => 'Nguyễn Tiến Dũng', 'role' => 'Route và kiểm thử', 'branch' => 'feature/b03-dung'],
    ['name' => 'Trần Nguyên Vũ', 'role' => 'Form PHP, kiểm tra dữ liệu và CSRF', 'branch' => 'feature/b03-vu'],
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

    <h2>Thành viên và phân công Buổi 3</h2>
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
