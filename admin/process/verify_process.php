<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $_SESSION['error'] = "Invalid request.";
        redirect('admin/verify_reports.php');
    }

    $report_id = (int)($_POST['report_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $admin_id = $_SESSION['user_id'];

    if ($report_id && in_array($action, ['verify', 'reject'], true)) {
        $status = $action === 'verify' ? 'verified' : 'rejected';
        $stmt = $conn->prepare("UPDATE reports SET status = ?, verified_by = ?, verified_at = NOW() WHERE report_id = ?");
        $stmt->bind_param("sii", $status, $admin_id, $report_id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Report {$status} successfully";
            log_activity($conn, "{$status}_report", ucfirst($status) . " report #{$report_id}");
        } else {
            $_SESSION['error'] = "Failed to update report";
        }
    } else {
        $_SESSION['error'] = "Operation not allowed.";
    }

    redirect('admin/verify_reports.php');
}

redirect('admin/verify_reports.php');
?>

