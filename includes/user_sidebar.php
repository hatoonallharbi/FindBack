<?php
if (!function_exists('asset')) {
    require_once __DIR__ . '/functions.php';
}

$currentPage = basename($_SERVER['PHP_SELF']);
$navItems = [
    ['file' => 'dashboard.php', 'label' => 'Dashboard', 'icon' => 'dashboard'],
    ['file' => 'report_lost.php', 'label' => 'Report Lost', 'icon' => 'info'],
    ['file' => 'report_found.php', 'label' => 'Report Found', 'icon' => 'phone'],
    ['file' => 'search.php', 'label' => 'Search', 'icon' => 'search'],
    ['file' => 'my_reports.php', 'label' => 'My Reports', 'icon' => 'document'],
    ['file' => 'messages.php', 'label' => 'Messages', 'icon' => 'message'],
];
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <a href="<?= asset('index.php') ?>" class="sidebar-logo">
            <?= icon_svg('logo', 'icon-logo') ?>
            <span>FindBack</span>
        </a>
    </div>
    <nav class="sidebar-nav">
        <ul>
            <?php foreach ($navItems as $item): ?>
                <li>
                    <a href="<?= asset('user/' . $item['file']) ?>" class="<?= $currentPage === $item['file'] ? 'active' : '' ?>">
                        <?= icon_svg($item['icon'], 'icon-nav') ?>
                        <?= $item['label'] ?>
                    </a>
                </li>
            <?php endforeach; ?>
            <li class="logout-item">
                <a href="<?= asset('auth/logout.php') ?>" class="logout-link-sidebar">
                    <?= icon_svg('logout', 'icon-nav') ?>
                    Logout
                </a>
            </li>
        </ul>
    </nav>
</aside>

