<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_login();

$report_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

$stmt = $conn->prepare("SELECT r.*, c.category_name, u.full_name, u.email, u.phone 
                        FROM reports r 
                        JOIN categories c ON r.category_id = c.category_id 
                        JOIN users u ON r.user_id = u.user_id 
                        WHERE r.report_id = ?");
$stmt->bind_param("i", $report_id);
$stmt->execute();
$report = $stmt->get_result()->fetch_assoc();

$userId = $_SESSION['user_id'];
$isOwner = $report && $report['user_id'] == $userId;
$canView = $report && ($isOwner || $report['status'] === 'verified' || is_admin());

if (!$canView) {
    $_SESSION['error'] = "Report not available.";
    redirect('user/search.php');
}

$imageSrc = !empty($report['image_path']) ? asset($report['image_path']) : null;
$allowContact = !$isOwner && $report['status'] === 'verified';

$page_title = "View Report";
$page_css = "report";
$page_js = "report";
?>
<?php include '../includes/dashboard_no_header.php'; ?>

<div class="dashboard-layout">
    <?php include '../includes/user_sidebar.php'; ?>
    
    <main class="main-content">
        <h1>Report Details</h1>
        
        <div class="card report-layout">
            <div class="report-media">
                <?php if ($imageSrc): ?>
                    <img src="<?= htmlspecialchars($imageSrc) ?>" alt="<?= htmlspecialchars($report['item_name']) ?>">
                <?php else: ?>
                    <div class="no-report-image">No image available</div>
                <?php endif; ?>
            </div>

            <div class="report-panel">
                <div class="report-heading">
                    <div>
                        <p class="report-category"><?= htmlspecialchars($report['category_name']) ?></p>
                        <h2><?= htmlspecialchars($report['item_name']) ?></h2>
                    </div>
                    <div class="report-status">
                        <span class="badge badge-<?= $report['report_type'] ?>"><?= ucfirst($report['report_type']) ?></span>
                        <span class="badge badge-<?= $report['status'] ?>"><?= ucfirst($report['status']) ?></span>
                    </div>
                </div>

                <div class="detail-grid">
                    <div>
                        <span class="detail-label">Description</span>
                        <p><?= $report['description'] ? htmlspecialchars($report['description']) : '—' ?></p>
                    </div>
                    <div>
                        <span class="detail-label">Location</span>
                        <p><?= $report['location'] ? htmlspecialchars($report['location']) : '—' ?></p>
                    </div>
                    <div>
                        <span class="detail-label">Date Reported</span>
                        <p><?= date('M d, Y', strtotime($report['date_reported'])) ?></p>
                    </div>
                    <div>
                        <span class="detail-label">Reporter</span>
                        <p><?= htmlspecialchars($report['full_name']) ?></p>
                    </div>
                    <div>
                        <span class="detail-label">Contact</span>
                        <p>
                            <?= htmlspecialchars($report['email']) ?>
                            <?php if ($report['phone']): ?>
                                <br><?= htmlspecialchars($report['phone']) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>

                <?php if ($allowContact): ?>
                <div class="contact-panel">
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
                    <?php endif; ?>
                    <h3>Contact Reporter</h3>
                    <form method="POST" action="process/message_process.php">
                        <input type="hidden" name="receiver_id" value="<?= $report['user_id'] ?>">
                        <input type-hidden name="report_id" value="<?= $report['report_id'] ?>">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
                        <div class="form-group">
                            <textarea name="message_text" rows="4" placeholder="Type your message..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

