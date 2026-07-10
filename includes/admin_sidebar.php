<?php
if (!function_exists('asset')) {
    require_once __DIR__ . '/functions.php';
}
//$_SERVER['PHP_SELF'] المسار الكامل للصفحه
//basename ياخذ الجزء لاخير بس (اسم الصفحه)
//يعرف اي صفحه حنا فيها
$currentPage = basename($_SERVER['PHP_SELF']);
//محتويات القايمه الجانبيه
$adminNav = [
    ['file' => 'admin_dashboard.php', 'label' => 'Dashboard', 'icon' => 'dashboard'],
    ['file' => 'verify_reports.php', 'label' => 'Verify Reports', 'icon' => 'check'],
    ['file' => 'manage_users.php', 'label' => 'Manage Users', 'icon' => 'user-outline'],
    ['file' => 'manage_items.php', 'label' => 'Manage Items', 'icon' => 'document'],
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
<!--ينشئ رابط لكل عنصر بالمصفوفه-->
        <ul>
            <?php foreach ($adminNav as $item): ?>
                <li>
            <!--يعطي الصفحه الحاليه لون مختلف-->
                    <a href="<?= asset('admin/' . $item['file']) ?>" class="<?= $currentPage === $item['file'] ? 'active' : '' ?>">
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

