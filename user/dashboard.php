<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_login();

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM reports WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total_reports = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM reports WHERE user_id = ? AND status = 'claimed'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$claimed = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM reports WHERE user_id = ? AND status = 'pending'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$pending = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare("SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recent_reports = $stmt->get_result();

$page_title = "Dashboard";
$page_css = "dashboard";
$page_js = "dashboard";
?>
<?php include '../includes/dashboard_no_header.php'; ?>

<div class="dashboard-layout">
    <?php include '../includes/user_sidebar.php'; ?>

    <main class="main-content">
        <h1>Dashboard</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <?= icon_svg('document') ?>
                </div>
                <div class="stat-info">
                    <h3><?= $total_reports ?></h3>
                    <p>Total Reports</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <?= icon_svg('check') ?>
                </div>
                <div class="stat-info">
                    <h3><?= $claimed ?></h3>
                    <p>Claimed Items</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <?= icon_svg('info') ?>
                </div>
                <div class="stat-info">
                    <h3><?= $pending ?></h3>
                    <p>Pending Reports</p>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2>Recent Reports</h2>
            <table class="reports-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($report = $recent_reports->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($report['item_name']) ?></td>
                        <td><span class="badge badge-<?= $report['report_type'] ?>"><?= ucfirst($report['report_type']) ?></span></td>
                        <td><span class="badge badge-<?= $report['status'] ?>"><?= ucfirst($report['status']) ?></span></td>
                        <td><?= date('M d, Y', strtotime($report['created_at'])) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

