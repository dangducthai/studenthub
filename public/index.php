<?php

declare(strict_types=1);

$name = is_string($_GET['name'] ?? null) ? trim($_GET['name']) : 'bạn';
$safeName = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>StudentHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main class="container">
    <p>StudentHub · Buổi 3</p>
    <h1>Xin chào, <?= $safeName ?>!</h1>
    <p>Quản lý khóa học và đăng ký học phần</p>
    <p><a class="primary" href="course_create.php">Thêm học phần →</a></p>
    <p>Thử nhập mã, tên và số tín chỉ. Bản thực hành kiểm tra thông tin bằng PHP, chưa ghi dữ liệu vào MySQL.</p>
    <nav class="links">
        <a href="../docs/wireframes.html">Xem wireframe</a>
        <a href="about.php">Thành viên nhóm</a>
        <a href="db_test.php">Kiểm tra MySQL</a>
    </nav>
</main>
</body>
</html>
