<?php
if (!function_exists('asset')) {
    require_once __DIR__ . '/functions.php';
}

$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
if ($currentScript === 'index.php'): ?>
    <footer class="main-footer">
        <div class="footer-content">
            <p>&copy; <?= date('Y') ?> FindBack. All rights reserved.</p>
        </div>
    </footer>
<?php endif; ?>
    <script src="<?= asset('assets/js/global.js') ?>"></script>
    <?php if (!empty($page_js)): ?>
        <script src="<?= asset("assets/js/{$page_js}.js") ?>"></script>
    <?php endif; ?>
</body>
</html>
