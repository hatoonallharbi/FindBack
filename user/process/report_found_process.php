<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $_SESSION['error'] = "Invalid request.";
        redirect('user/report_found.php');
    }

    $user_id = $_SESSION['user_id'];
    $item_name = sanitize_input($_POST['item_name'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $description = sanitize_input($_POST['description'] ?? '');
    $location = sanitize_input($_POST['location'] ?? '');
    $date_reported = $_POST['date_reported'] ?? '';

    $dateValid = DateTime::createFromFormat('Y-m-d', $date_reported);
    if (!$item_name || !$category_id || !$dateValid || $dateValid->format('Y-m-d') !== $date_reported || !$location) {
        $_SESSION['error'] = "Please fill required fields correctly.";
        redirect('user/report_found.php');
    }

    $image_path = store_report_image($_FILES['image'] ?? null);

    $stmt = $conn->prepare("INSERT INTO reports (user_id, report_type, item_name, category_id, description, location, date_reported, image_path) VALUES (?, 'found', ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isissss", $user_id, $item_name, $category_id, $description, $location, $date_reported, $image_path);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Found item reported successfully";
        redirect('user/my_reports.php');
    }

    delete_report_image($image_path);
    $_SESSION['error'] = "Failed to submit report";
    redirect('user/report_found.php');
}

redirect('user/report_found.php');
?>

