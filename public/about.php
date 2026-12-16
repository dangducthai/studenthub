<?php

declare(strict_types=1);

$members = [
    ['name' => 'Nguyễn Văn A', 'role' => 'Nhóm trưởng'],
    ['name' => 'Trần Thị B', 'role' => 'Cơ sở dữ liệu'],
    ['name' => 'Lê Văn C', 'role' => 'Giao diện'],
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="vi">
<head><meta charset="utf-8"><title>Giới thiệu nhóm</title></head>
<body>
<h1>Nhóm StudentHub</h1>
<ul>
<?php foreach ($members as $member): ?>
    <li><?= e($member['name']) ?> — <?= e($member['role']) ?></li>
<?php endforeach; ?>
</ul>
<p>Đề tài dự kiến: Quản lý khóa học và đăng ký học phần.</p>
</body>
</html>
