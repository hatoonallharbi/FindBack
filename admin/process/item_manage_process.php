<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $_SESSION['error'] = "Invalid request.";
        redirect('admin/manage_items.php');
    }

    $report_id = (int)($_POST['report_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'delete' && $report_id) {
        $imageStmt = $conn->prepare("SELECT image_path FROM reports WHERE report_id = ?");
        $imageStmt->bind_param("i", $report_id);
        $imageStmt->execute();
        $image = $imageStmt->get_result()->fetch_assoc()['image_path'] ?? null;

        $stmt = $conn->prepare("DELETE FROM reports WHERE report_id = ?");
        $stmt->bind_param("i", $report_id);

        if ($stmt->execute()) {
            delete_report_image($image);
            $_SESSION['success'] = "Report deleted successfully";
            log_activity($conn, 'delete_report', "Deleted report #{$report_id}");
            
        } else {
            $_SESSION['error'] = "Failed to delete report";
           
        }
    } else {
        $_SESSION['error'] = $_SESSION['error'] ?? "Operation not allowed.";
    }

    redirect('admin/manage_items.php');
}

redirect('admin/manage_items.php');
?>

