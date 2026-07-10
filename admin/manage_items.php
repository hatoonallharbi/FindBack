<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_admin();

$reports = $conn->query("SELECT r.*, c.category_name, u.full_name 
                      FROM reports r 
                      JOIN categories c ON r.category_id = c.category_id 
                      JOIN users u ON r.user_id = u.user_id 
                      ORDER BY r.created_at DESC");

$page_title = "Manage Items";
$page_css = "admin";
$page_js = "admin";
?>
<?php include '../includes/admin_no_header.php'; ?>

<div class="dashboard-layout">
    <?php include '../includes/admin_sidebar.php'; ?>
    
    <main class="main-content">
        <h1>Manage Items</h1>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <!--جدول الصفحه الرئيسي-->
        <div class="card">
            <table class="reports-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Reporter</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($report = $reports->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($report['item_name']) ?></td>
                        <td><?= htmlspecialchars($report['category_name']) ?></td>
                        <td><span class="badge badge-<?= $report['report_type'] ?>"><?= ucfirst($report['report_type']) ?></span></td>
                        <td><span class="badge badge-<?= $report['status'] ?>"><?= ucfirst($report['status']) ?></span></td>
                        <td><?= htmlspecialchars($report['full_name']) ?></td>
                        <td><?= date('M d, Y', strtotime($report['created_at'])) ?></td>
                        <td>
                    <!--حذف القيم-->
                            <form method="POST" action="process/item_manage_process.php" style="display: inline;">
                                <input type="hidden" name="report_id" value="<?= $report['report_id'] ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

