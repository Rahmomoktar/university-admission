<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Mark all notifications as read
if (isset($_GET['mark_read']) && $_GET['mark_read'] == 1) {
    $stmt = $conn->prepare('UPDATE notifications SET is_read=1 WHERE user_id=?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch notifications
$notifications = [];
$stmt = $conn->prepare('SELECT id, message, is_read, created_at FROM notifications WHERE user_id=? ORDER BY created_at DESC');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($id, $message, $is_read, $created_at);
while ($stmt->fetch()) {
    $notifications[] = ['id'=>$id, 'message'=>$message, 'is_read'=>$is_read, 'created_at'=>$created_at];
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Notifications</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { margin:0; font-family:'Poppins', Arial, sans-serif; background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%); }
.container { max-width:600px; margin:60px auto; background:#fff; border-radius:16px; padding:32px; box-shadow:0 8px 32px rgba(60,51,132,0.15);}
h2 { text-align:center; color:#3c3384; margin-bottom:24px; }
.notification { padding:12px 16px; border-bottom:1px solid #eee; background:#f9f9f9; margin-bottom:6px; border-radius:6px; display:flex; justify-content:space-between; }
.notification.unread { font-weight:bold; background:#fff3cd; }
.mark-read { display:inline-block; margin-bottom:16px; padding:8px 16px; background:#3c3384; color:#fff; border-radius:6px; text-decoration:none;}
.mark-read:hover { background:#e67e22; }
</style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="mark-read"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    <h2><i class="fa-solid fa-bell"></i> Notifications</h2>
    <?php if(!empty($notifications)): ?>
        <?php foreach($notifications as $note): ?>
            <div class="notification <?= $note['is_read'] == 0 ? 'unread' : '' ?>">
                <span><?= htmlspecialchars($note['message']) ?></span>
                <small><?= date('M d, Y H:i', strtotime($note['created_at'])) ?></small>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align:center;">No notifications found.</p>
    <?php endif; ?>
</div>
</body>
</html>
