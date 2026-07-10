<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: ../user/dashboard.php");
    exit;
}
$page_title = "Login";
$page_css = "login";
$page_js = "login";
?>
<?php include '../includes/header.php'; ?>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <?= icon_svg('login', 'icon-logo') ?>
            <h2>Login</h2>
        </div>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <form id="loginForm" method="POST" action="process/login_process.php">
            <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Login</button>
            
            <p class="text-center">
                Don't have an account? <a href="register.php">Register here</a>
            </p>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

