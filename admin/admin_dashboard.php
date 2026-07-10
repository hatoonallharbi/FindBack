<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_admin();

$stmt = $conn->query("SELECT COUNT(*) as total FROM reports WHERE report_type = 'lost'");
$total_lost = $stmt->fetch_assoc()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM reports WHERE report_type = 'found'");
$total_found = $stmt->fetch_assoc()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM reports WHERE status = 'claimed'");
$total_claimed = $stmt->fetch_assoc()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM reports WHERE status = 'pending'");
$total_pending = $stmt->fetch_assoc()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'");
$total_users = $stmt->fetch_assoc()['total'];

$pending_reports = $conn->query("SELECT * FROM reports WHERE status = 'pending' ORDER BY created_at DESC LIMIT 10");

$page_title = "Admin Dashboard";
$page_css = "admin";
$page_js = "admin";
?>
<?php include '../includes/admin_no_header.php'; ?>

<div class="dashboard-layout">
    <?php include '../includes/admin_sidebar.php'; ?>
    
    <main class="main-content">
        <h1>Admin Dashboard</h1>
        
        <div class="stats-grid">
<!--المربع اللي داخله كلام-->
            <div class="stat-card">
                <div class="stat-icon">
                    <?= icon_svg('info') ?>
                </div>
                <div class="stat-info">
                    <h3><?= $total_lost ?></h3>
                    <p>Lost Items</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <?= icon_svg('phone') ?>
                </div>
                <div class="stat-info">
                    <h3><?= $total_found ?></h3>
                    <p>Found Items</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <?= icon_svg('check') ?>
                </div>
                <div class="stat-info">
                    <h3><?= $total_claimed ?></h3>
                    <p>Claimed Items</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <?= icon_svg('info') ?>
                </div>
                <div class="stat-info">
                    <h3><?= $total_pending ?></h3>
                    <p>Pending Reports</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <?= icon_svg('user-outline') ?>
                </div>
                <div class="stat-info">
                    <h3><?= $total_users ?></h3>
                    <p>Total Users</p>
                </div>
            </div>
        </div>
        
        <div class="card">

<!--الجدول الرئيسي-->
            <h2>Pending Reports</h2>
            <table class="reports-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Type</th>
                        <th>Reporter</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($report = $pending_reports->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($report['item_name']) ?></td>
                    <!-- spane يلون المحتوى-->
                        <td><span class="badge badge-<?= $report['report_type'] ?>"><?= ucfirst($report['report_type']) ?></span></td>
                        <td>
                            <?php
                            $user_stmt = $conn->prepare("SELECT full_name FROM users WHERE user_id = ?");
                            $user_stmt->bind_param("i", $report['user_id']);
                            $user_stmt->execute();
                            $user = $user_stmt->get_result()->fetch_assoc();
                            echo htmlspecialchars($user['full_name']);
                            ?>
                        </td>
                        <td><?= date('M d, Y', strtotime($report['created_at'])) ?></td>
                        <td>
                            <a href="verify_reports.php?id=<?= $report['report_id'] ?>" class="btn btn-primary btn-sm">Review</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

