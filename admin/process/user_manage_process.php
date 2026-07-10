<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $_SESSION['error'] = "Invalid request.";
        redirect('admin/manage_users.php');
    }

    $user_id = (int)($_POST['user_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'delete' && $user_id && $user_id !== $_SESSION['user_id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "User deleted successfully";
            log_activity($conn, 'delete_user', "Deleted user #{$user_id}");
        } else {
            $_SESSION['error'] = "Failed to delete user";
        }
    } else {
        $_SESSION['error'] = $_SESSION['error'] ?? "Operation not allowed.";
    }

    redirect('admin/manage_users.php');
}

redirect('admin/manage_users.php');
?>

