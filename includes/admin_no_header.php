<?php
// قالب جاهز لترتيب الصفحه
if (!function_exists('asset')) {
    require_once __DIR__ . '/functions.php';
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
<!--الصفحه على حجم الشاشه-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?>FindBack</title>
    <link rel="stylesheet" href="<?= asset('assets/css/global.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/icons.css') ?>">
    <?php if (!empty($page_css)): ?>
        <link rel="stylesheet" href="<?= asset("assets/css/{$page_css}.css") ?>">
    <?php endif; ?>
</head>
<body>
