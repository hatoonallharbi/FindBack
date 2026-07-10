<?php
if (!function_exists('is_logged_in')) {
    require_once '../includes/functions.php';
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?>FindBack</title>
    <link rel="stylesheet" href="<?= asset('assets/css/dashboard-header.css') ?>">
    <?php if (!empty($page_css)): ?>
        <link rel="stylesheet" href="<?= asset("assets/css/{$page_css}.css") ?>">
    <?php endif; ?>
    <script src="<?= asset('assets/js/dashboard-header.js') ?>" defer></script>
</head>
<body>
    <header class="dashboard-header">
        <div class="header-content">
            <a href="../index.php" class="logo">
                <?= icon_svg('logo', 'icon-logo') ?>
                <span>FindBack</span>
            </a>
        </div>
    </header>

