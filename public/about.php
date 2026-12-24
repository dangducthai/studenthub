<?php

declare(strict_types=1);

$members = [
    ['name' => 'Đặng Đức Thái', 'role' => 'Nhóm trưởng, tích hợp, đăng nhập và phân quyền'],
    ['name' => 'Nguyễn Đức Tài', 'role' => 'Giao diện dùng chung và trải nghiệm sinh viên'],
    ['name' => 'Nguyễn Văn Dương', 'role' => 'Cơ sở dữ liệu, học kỳ, lớp và quy tắc nghiệp vụ'],
    ['name' => 'Nguyễn Tiến Dũng', 'role' => 'Đăng ký, hủy đăng ký và kiểm thử'],
    ['name' => 'Trần Nguyên Vũ', 'role' => 'Xử lý phía máy chủ và quản lý học phần'],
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
    <p><strong>Đề tài:</strong> <?= e($topic) ?></p>

    <h2>Đội ngũ phát triển</h2>
    <table>
        <thead>
        <tr><th>#</th><th>Họ tên</th><th>Trách nhiệm chính</th></tr>
        </thead>
        <tbody>
        <?php foreach ($members as $i => $member): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($member['name']) ?></td>
                <td><?= e($member['role']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <p><a href="index.php">← Về trang chủ</a></p>
</main>
</body>
</html>
