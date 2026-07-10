<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
 
$report_id = isset($_GET['id']) ? filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT) : null;
// يجلب بيانات التقرير
if ($report_id) {
    $stmt = $conn->prepare("SELECT r.*, c.category_name, u.full_name, u.email 
                            FROM reports r 
                         --شرط الربط on
                         --عشان نطلع اسم الغرض من ال id
                            JOIN categories c ON r.category_id = c.category_id 
                            JOIN users u ON r.user_id = u.user_id 
                            WHERE r.report_id = ?");
    $stmt->bind_param("i", $report_id);
    $stmt->execute();
     
     $report = $stmt->get_result()->fetch_assoc();
     // if ($report_id) {
    $stmt = $conn->prepare("SELECT r.*, c.category_name, u.full_name, u.email 
                            FROM reports r 
                         --شرط الربط on
                         --عشان نطلع اسم الغرض من ال id
                            JOIN categories c ON r.category_id = c.category_id 
                            JOIN users u ON r.user_id = u.user_id 
                            WHERE r.report_id = ?");
    $stmt->bind_param("i", $report_id);
    $stmt->execute();
    
     $report = $stmt->get_result()->fetch_assoc() ;
     // يجلب جدول بكل التقارير المعلقه
} else {
   
    $reports = $conn->query("SELECT r.*, c.category_name, u.full_name 
                          FROM reports r 
                          JOIN categories c ON r.category_id = c.category_id 
                          JOIN users u ON r.user_id = u.user_id 
                          WHERE r.status = 'pending' 
                          ORDER BY r.created_at DESC");
}

$page_title = "Verify Reports";
$page_css = "admin";
$page_js = "admin";
?>
<?php include '../includes/admin_no_header.php'; ?>

<div class="dashboard-layout">
    <?php include '../includes/admin_sidebar.php'; ?>
    
    <main class="main-content">
        <h1>Verify Reports</h1>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <!--عرض الصور -->
        <?php if ($report_id && $report): ?>
            <div class="card">
                <?php if ($report['image_path']): ?>
                    <img src="<?= asset($report['image_path']) ?>" alt="<?= htmlspecialchars($report['item_name']) ?>" class="report-image">
                <?php endif; ?>
                <!--الصفحة اللي تضهر اذا ضغطت على عرض-->
                <div class="report-details">
                    <h2><?= htmlspecialchars($report['item_name']) ?></h2>
                    <p><strong>Type:</strong> <span class="badge badge-<?= $report['report_type'] ?>"><?= ucfirst($report['report_type']) ?></span></p>
                    <p><strong>Category:</strong> <?= htmlspecialchars($report['category_name']) ?></p>
                    <p><strong>Reporter:</strong> <?= htmlspecialchars($report['full_name']) ?> (<?= htmlspecialchars($report['email']) ?>)</p>
                    <p><strong>Location:</strong> <?= htmlspecialchars($report['location']) ?></p>
                    <p><strong>Description:</strong> <?= htmlspecialchars($report['description']) ?></p>
                    <p><strong>Date Reported:</strong> <?= date('M d, Y', strtotime($report['date_reported'])) ?></p>
                </div>
                
                <div class="verify-actions">
                    <form method="POST" action="process/verify_process.php" style="display: inline;">
                <!--ارسال بيانات لايراها المستخدم-->
                        <input type="hidden" name="report_id" value="<?= $report['report_id'] ?>">
                        <input type="hidden" name="action" value="verify">
                
                        <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
                        <button type="submit" class="btn btn-primary">Verify</button>
                    </form>
                    
                    <form method="POST" action="process/verify_process.php" style="display: inline;">
                        <input type="hidden" name="report_id" value="<?= $report['report_id'] ?>">
                        <input type="hidden" name="action" value="reject">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
                        <button type="submit" class="btn btn-danger">Reject</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
        <!--الجدول اول مادخل الصفحه-->
            <div class="card">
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
                        <?php if (isset($reports) && $reports->num_rows > 0): ?>
                            <?php while ($r = $reports->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($r['item_name']) ?></td>
                                <td><span class="badge badge-<?= $r['report_type'] ?>"><?= ucfirst($r['report_type']) ?></span></td>
                                <td><?= htmlspecialchars($r['full_name']) ?></td>
                                <td><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
                                <td>
                                    <a href="?id=<?= $r['report_id'] ?>" class="btn btn-primary btn-sm">Review</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                
                                <td colspan="5" class="text-center">No pending reports</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

