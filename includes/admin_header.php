<?php
if (!function_exists('is_logged_in')) {
    require_once '../includes/functions.php';
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
<!--العرض على حجم الشاشه-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?>FindBack</title>
    <link rel="stylesheet" href="<?= asset('assets/css/admin-header.css') ?>">
    <?php if (!empty($page_css)): ?>
        <link rel="stylesheet" href="<?= asset("assets/css/{$page_css}.css") ?>">
    <?php endif; ?>
    <!--تاجيل حتى تتحمل الصفحهdefer-->
    <script src="<?= asset('assets/js/dashboard-header.js') ?>" defer></script>
</head>
    <!--هيدر الصفحه الرئيسيه-->
<body>
    <header class="admin-header">
        <div class="header-content">
            <!--اذا ضغطت على الشعار ينقلك للصفحه الرئيسيه-->
            <a href="../index.php" class="logo">
                <?= icon_svg('logo', 'icon-logo') ?>
                <span>FindBack</span>
            </a>
            <nav class="main-nav">
                <a href="admin_dashboard.php">Admin</a>
                <a href="../user/search.php">Search</a>
                <a href="../user/messages.php">Messages</a>
                <div class="user-menu">
                    <button class="user-menu-btn" id="userMenuBtn">
                        <?= icon_svg('user-outline') ?>
                    </button>
                    <div class="user-menu-dropdown" id="userMenuDropdown">
                        <a href="../auth/logout.php" class="logout-link">
                            <?= icon_svg('logout') ?>
                            Logout
                        </a>
                    </div>
                </div>
            </nav>
        </div>
    </header>

