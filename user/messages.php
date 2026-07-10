<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_login();

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT m.*, u.full_name as sender_name, r.item_name 
                        FROM messages m 
                        JOIN users u ON m.sender_id = u.user_id 
                        LEFT JOIN reports r ON m.report_id = r.report_id 
                        WHERE m.receiver_id = ? 
                        ORDER BY m.sent_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$messages = $stmt->get_result();
$markRead = $conn->prepare("UPDATE messages SET is_read = 1 WHERE receiver_id = ? AND is_read = 0");
$markRead->bind_param("i", $user_id);
$markRead->execute();
$markRead->close();

$page_title = "Messages";
$page_css = "messages";
$page_js = "messages";
?>
<?php include '../includes/dashboard_no_header.php'; ?>

<div class="dashboard-layout">
    <?php include '../includes/user_sidebar.php'; ?>
    
    <main class="main-content">
        <h1>Messages</h1>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <div class="messages-list">
            <?php if ($messages->num_rows > 0): ?>
                <?php while ($message = $messages->fetch_assoc()): ?>
                <div class="message-card <?= !$message['is_read'] ? 'unread' : '' ?>">
                    <div class="message-header">
                        <h3><?= htmlspecialchars($message['sender_name']) ?></h3>
                        <span class="message-time"><?= date('M d, Y H:i', strtotime($message['sent_at'])) ?></span>
                    </div>
                    <?php if ($message['item_name']): ?>
                        <p class="message-item">Regarding: <?= htmlspecialchars($message['item_name']) ?></p>
                    <?php endif; ?>
                    <p class="message-text"><?= htmlspecialchars($message['message_text']) ?></p>
                  

                   <a href="reply.php?to=<?= $message['sender_id'] ?>&report=<?= $message['report_id'] ?>" 
   class="btn btn-secondary btn-sm" 
   style="margin-top:10px; display:inline-block;">
    Reply
</a>


                    <?php if ($message['report_id']): ?>
                        <a href="view_report.php?id=<?= $message['report_id'] ?>" class="btn btn-primary btn-sm">View Report</a>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="card">
                    <p class="text-center">No messages found</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>

