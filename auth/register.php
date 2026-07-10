<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: ../user/dashboard.php");
    exit;
}
$page_title = "Register";
$page_css = "register";
$page_js = "register";
?>
<?php include '../includes/header.php'; ?>

<div class="register-container">
    <div class="register-card">
        <div class="register-header">
            <?= icon_svg('register', 'icon-logo') ?>
            <h2>Create Account</h2>
        </div>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <form id="registerForm" method="POST" action="process/register_process.php">
            <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required>
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone">
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Register</button>
            
            <p class="text-center">
                Already have an account? <a href="login.php">Login here</a>
            </p>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

