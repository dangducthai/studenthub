<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/course_validation.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
$_SESSION['course_token'] ??= bin2hex(random_bytes(32));
$token = $_SESSION['course_token'];
$course = courseData([]);
$errors = [];
$warning = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['_csrf'] ?? null;
    if (!is_string($submittedToken) || !hash_equals($token, $submittedToken)) {
        http_response_code(403);
        $warning = 'Phiên gửi không hợp lệ. Vui lòng nhập lại và gửi bằng biểu mẫu bên dưới.';
    } else {
        $course = courseData($_POST);
        $errors = courseErrors($course);
        if (!$errors) {
            // Chỉ giữ kết quả đến lần hiển thị tiếp theo, không ghi vào CSDL.
            $_SESSION['course_result'] = $course;
            header('Location: course_create.php?result=1', true, 303);
            exit;
        }
        http_response_code(422);
        $warning = 'Vui lòng kiểm tra lại ' . count($errors) . ' trường được đánh dấu bên dưới.';
    }
} elseif (($_GET['result'] ?? '') === '1' && isset($_SESSION['course_result'])) {
    $course = $_SESSION['course_result'];
    unset($_SESSION['course_result']);
    $success = true;
}
session_write_close();

$fields = [
    'code' => ['Mã học phần', 'VD: WEB101', '3–20 chữ cái không dấu hoặc chữ số, bắt đầu bằng chữ cái.'],
    'title' => ['Tên học phần', 'VD: Lập trình Web', 'Từ 3 đến 200 ký tự.'],
    'credits' => ['Số tín chỉ', 'VD: 3', 'Số nguyên từ 1 đến 10.'],
];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thêm học phần · StudentHub</title>
    <link rel="stylesheet" href="../assets/css/course.css">
</head>
<body>
<header><nav>
    <a class="brand" href="index.php"><span>SH</span>StudentHub</a>
    <a href="index.php">← Trang chủ</a>
</nav></header>
<main>
    <p class="eyebrow">QUẢN LÝ HỌC PHẦN</p>
    <h1>Thêm học phần</h1>
    <p class="subtitle">Kiểm tra thông tin học phần trước khi đưa vào danh mục.</p>
    <div class="columns">
        <form method="post" action="course_create.php" novalidate>
            <input type="hidden" name="_csrf" value="<?= escapeHtml($token) ?>">
            <h2>Thông tin học phần</h2>
            <p class="note">Tất cả các trường đều bắt buộc.</p>
            <?php if ($success): ?>
                <p class="confirmation" role="status">Thông tin hợp lệ. <a href="#result">Xem kết quả</a></p>
            <?php endif; ?>
            <?php if ($warning !== ''): ?>
                <p class="warning" role="alert"><?= escapeHtml($warning) ?></p>
            <?php endif; ?>
            <?php foreach ($fields as $key => [$label, $example, $hint]): ?>
                <label for="<?= $key ?>"><?= $label ?></label>
                <input type="text" id="<?= $key ?>" name="<?= $key ?>" required
                       <?= $key === 'credits' ? 'inputmode="numeric"' : '' ?>
                       value="<?= escapeHtml($course[$key]) ?>" placeholder="<?= escapeHtml($example) ?>"
                       aria-invalid="<?= isset($errors[$key]) ? 'true' : 'false' ?>"
                       aria-describedby="<?= $key ?>-help" <?= array_key_first($errors) === $key ? 'autofocus' : '' ?>>
                <small id="<?= $key ?>-help"><?= escapeHtml($errors[$key] ?? $hint) ?></small>
            <?php endforeach; ?>
            <div class="buttons">
                <button type="submit">Kiểm tra thông tin</button>
                <a href="course_create.php">Nhập lại</a>
            </div>
        </form>
        <aside>
            <section id="result">
                <div class="art" aria-hidden="true">
                    <svg width="182" height="120" viewBox="0 0 182 120" fill="none">
                        <circle cx="94" cy="61" r="51" fill="#c5d6ff"/>
                        <path d="M18 39h14m-7-7v14m123 27h12m-6-6v12" stroke="#4261bf" stroke-width="3"/>
                        <circle cx="144" cy="26" r="5" fill="#f4a53b"/>
                        <path d="M36 37q30-10 55 5 26-15 55-5v58q-29-7-55 5-27-12-55-5Z" fill="#2747b0"/>
                        <path d="M42 28q25-6 49 9 24-15 49-9v59q-25-5-49 9-24-14-49-9Z" fill="white"/>
                        <path d="M91 37v58M52 44l27 5m-27 7 27 5m-27 7 17 3m34-22 26-5m-26 17 26-5" stroke="#96aceb" stroke-width="3"/>
                        <path d="M115 26v26l7-6 7 4V26" fill="#f4a53b"/>
                    </svg>
                </div>
                <div class="summary">
                    <h2>Kết quả kiểm tra</h2>
                    <?php if ($success): ?>
                        <p class="valid">✓ Thông tin hợp lệ</p>
                        <dl>
                        <?php foreach ($fields as $key => [$label]): ?>
                            <dt><?= $label ?></dt><dd><?= escapeHtml($course[$key]) ?></dd>
                        <?php endforeach; ?>
                        </dl>
                    <?php else: ?>
                        <p><?= $errors ? 'Sửa các trường báo lỗi rồi kiểm tra lại.' : 'Sau khi kiểm tra, thông tin hợp lệ sẽ xuất hiện tại đây.' ?></p>
                    <?php endif; ?>
                </div>
            </section>
            <p class="note">Bản thực hành Buổi 3 · Dữ liệu chưa được lưu vào cơ sở dữ liệu.</p>
        </aside>
    </div>
</main>
</body>
</html>
