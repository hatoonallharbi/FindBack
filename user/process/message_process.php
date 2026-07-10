<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $_SESSION['error'] = "Invalid request.";
        redirect('user/search.php');
    }

    $sender_id = $_SESSION['user_id'];
    $receiver_id = (int)($_POST['receiver_id'] ?? 0);
    $report_id = (int)($_POST['report_id'] ?? 0);
    $message_text = sanitize_input($_POST['message_text'] ?? '');

    if (!$receiver_id || !$report_id || !$message_text || $receiver_id === $sender_id) {
        $_SESSION['error'] = "Invalid message data.";
        redirect('user/view_report.php?id=' . $report_id);
    }

    $reportStmt = $conn->prepare("SELECT user_id, status FROM reports WHERE report_id = ?");
    $reportStmt->bind_param("i", $report_id);
    $reportStmt->execute();
    $report = $reportStmt->get_result()->fetch_assoc();

    if (!$report || $report['user_id'] != $receiver_id || $report['status'] !== 'verified') {
        $_SESSION['error'] = "You are not allowed to contact this reporter.";
        redirect('user/view_report.php?id=' . $report_id);
    }

    $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, report_id, message_text) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $sender_id, $receiver_id, $report_id, $message_text);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Message sent successfully";
    } else {
        $_SESSION['error'] = "Failed to send message";
    }

    redirect('user/view_report.php?id=' . $report_id);
}

redirect('user/search.php');
?>

