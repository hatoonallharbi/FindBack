<?php
if (!function_exists('asset')) {
    require_once __DIR__ . '/functions.php';
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?>FindBack</title>
    <link rel="stylesheet" href="<?= asset('assets/css/global.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/icons.css') ?>">
    <?php if (!empty($page_css)): ?>
        <link rel="stylesheet" href="<?= asset("assets/css/{$page_css}.css") ?>">
    <?php endif; ?>
</head>
<body>
    <header class="main-header">
        <div class="header-content">
    <!--اذا ضغطت على اللوقو ينقلني للصفحه الرئيسيه-->
            <a href="<?= asset('index.php') ?>" class="logo">
                <?= icon_svg('logo', 'icon-logo') ?>
                <span>FindBack</span>
            </a>
            <nav class="main-nav">
                <?php if (is_logged_in()): ?>
                    <?php if (is_admin()): ?>
                        <a href="<?= asset('admin/admin_dashboard.php') ?>">Admin</a>
                    <?php else: ?>
                        <a href="<?= asset('user/dashboard.php') ?>">Dashboard</a>
                    <?php endif; ?>
                    <a href="<?= asset('user/search.php') ?>">Search</a>
                    <a href="<?= asset('user/messages.php') ?>">Messages</a>
                    <a href="<?= asset('auth/logout.php') ?>">Logout</a>
                <?php else: ?>
                    <a href="<?= asset('auth/login.php') ?>" class="nav-link-login">
                        <?= icon_svg('login', 'icon-login') ?>
                        Login
                    </a>
                    <a href="<?= asset('auth/register.php') ?>" class="nav-link-register">
                        <?= icon_svg('register', 'icon-register') ?>
                        Register
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
