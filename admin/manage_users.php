<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_admin();

$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

$page_title = "Manage Users";
$page_css = "admin";
$page_js = "admin";
?>
<?php include '../includes/admin_no_header.php'; ?>

<div class="dashboard-layout">
    <?php include '../includes/admin_sidebar.php'; ?>
    
    <main class="main-content">
        <h1>Manage Users</h1>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <!-- جدول الصفحه الرئيسيه-->
        <div class="card">
            <table class="reports-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['full_name']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['phone'] ?: '-') ?></td>
                        <td><span class="badge badge-<?= $user['role'] ?>"><?= ucfirst($user['role']) ?></span></td>
                        <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                        <td>
                    <!--منع الادمن من حذف نفسه-->
                            <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                <form method="POST" action="process/user_manage_process.php" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

