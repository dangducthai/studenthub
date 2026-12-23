<?php

declare(strict_types=1);

function escapeHtml(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function courseField(array $post, string $key): string
{
    $value = $post[$key] ?? '';
    if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')) {
        return '';
    }

    return trim(preg_replace('/\s+/u', ' ', $value) ?? '', ' ');
}

function courseData(array $post): array
{
    return [
        'code' => strtoupper(courseField($post, 'code')),
        'title' => courseField($post, 'title'),
        'credits' => courseField($post, 'credits'),
    ];
}

function courseErrors(array $course): array
{
    $errors = [];
    if ($course['code'] === '') {
        $errors['code'] = 'Vui lòng nhập mã học phần.';
    } elseif (!preg_match('/^[A-Z][A-Z0-9]{2,19}$/D', $course['code'])) {
        $errors['code'] = 'Mã gồm 3–20 chữ cái A–Z hoặc chữ số, bắt đầu bằng chữ cái.';
    }

    $title = $course['title'];
    if ($title === '') {
        $errors['title'] = 'Vui lòng nhập tên học phần.';
    } elseif (mb_strlen($title, 'UTF-8') < 3 || mb_strlen($title, 'UTF-8') > 200) {
        $errors['title'] = 'Tên học phần phải dài từ 3 đến 200 ký tự.';
    } elseif (!preg_match('/\p{L}/u', $title) || preg_match('/[<>\p{C}]/u', $title)) {
        $errors['title'] = 'Tên phải có chữ cái, không chứa dấu <, > hoặc ký tự điều khiển.';
    }

    if ($course['credits'] === '') {
        $errors['credits'] = 'Vui lòng nhập số tín chỉ.';
    } elseif (!preg_match('/^(?:[1-9]|10)$/D', $course['credits'])) {
        $errors['credits'] = 'Nhập số nguyên từ 1 đến 10, không thêm số 0 ở đầu.';
    }

    return $errors;
}
