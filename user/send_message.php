<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_login();

$sender_id = $_SESSION['user_id'];
$receiver_id = $_POST['receiver_id'];
$report_id = $_POST['report_id'];
$message_text = $_POST['message_text'];

$stmt = $conn->prepare("INSERT INTO messages 
    (sender_id, receiver_id, report_id, message_text, is_read) 
    VALUES (?, ?, ?, ?, 0)");
$stmt->bind_param("iiis", $sender_id, $receiver_id, $report_id, $message_text);

if ($stmt->execute()) {
    $_SESSION['success'] = "Message sent successfully!";
} else {
    $_SESSION['error'] = "Failed to send message.";
}

header("Location: messages.php");
exit;
