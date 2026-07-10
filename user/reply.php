<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_login();

$page_title = "Reply";
$page_css = "messages"; 


$receiver_id = $_GET['to']; 
$report_id = $_GET['report'];
?>

<?php include '../includes/dashboard_no_header.php'; ?>

<div class="dashboard-layout">
    <?php include '../includes/user_sidebar.php'; ?>
    
    <main class="main-content">
        <h1>Reply</h1>
        <?php
// جلب المحادثة بين المستخدمين
$chat = $conn->prepare("
    SELECT m.*, u.full_name 
    FROM messages m
    JOIN users u ON u.user_id = m.sender_id
    WHERE (sender_id = ? AND receiver_id = ?)
       OR (sender_id = ? AND receiver_id = ?)
    ORDER BY sent_at ASC
");
$chat->bind_param("iiii", $_SESSION['user_id'], $receiver_id, $receiver_id, $_SESSION['user_id']);
$chat->execute();
$messages_list = $chat->get_result();
?>

<div class='chat-box'>
    <?php while($msg = $messages_list->fetch_assoc()): ?>
        <div class="chat-message <?= $msg['sender_id']==$_SESSION['user_id'] ? 'me' : 'other' ?>">
            <p class="bubble"><?= htmlspecialchars($msg['message_text']) ?></p>
            <span class="time"><?= date('H:i', strtotime($msg['sent_at'])) ?></span>
        </div>
    <?php endwhile; ?>
</div>


        <form method="POST" action="send_message.php">
            <input type="hidden" name="receiver_id" value="<?= $receiver_id ?>">
            <input type="hidden" name="report_id" value="<?= $report_id ?>">

           <div class="reply-box">
    <textarea name="message_text" required placeholder="Write your message..."></textarea>
</div>


            <button type="submit" class="btn btn-primary">Send</button>
        </form>
    </main>
</div>

<?php include '../includes/footer.php'; ?>
