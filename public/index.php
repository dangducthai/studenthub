<?php

declare(strict_types=1);

$name = trim((string) ($_GET['name'] ?? 'bạn'));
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
    <h1>Xin chào, <?= $safeName ?>!</h1>
    <p>Project StudentHub đang chạy bằng PHP.</p>
    <p><a href="db_test.php">Kiểm tra kết nối MySQL</a></p>
</main>
</body>
</html>
