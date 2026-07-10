<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_login();

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT r.*, c.category_name FROM reports r 
                        JOIN categories c ON r.category_id = c.category_id 
                        WHERE r.user_id = ? 
                        ORDER BY r.created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$reports = $stmt->get_result();

$page_title = "My Reports";
$page_css = "report";
$page_js = "report";
?>
<?php include '../includes/dashboard_no_header.php'; ?>

<div class="dashboard-layout">
    <?php include '../includes/user_sidebar.php'; ?>
    
    <main class="main-content">
        <h1>My Reports</h1>
        
        <div class="card">
			<table class="reports-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($reports->num_rows > 0): ?>
                        <?php while ($report = $reports->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($report['item_name']) ?></td>
                            <td><?= htmlspecialchars($report['category_name']) ?></td>
							<td><span class="badge badge-<?= ucfirst($report['report_type']) ?>"><?= ucfirst($report['report_type']) ?></span></td>
							<td><span class="badge badge-<?= ucfirst($report['status']) ?>"><?= ucfirst($report['status']) ?></span></td>
                            <td><?= date('M d, Y', strtotime($report['created_at'])) ?></td>
                            <td>
                                <a href="view_report.php?id=<?= $report['report_id'] ?>" class="btn btn-primary btn-sm">View</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No reports found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

