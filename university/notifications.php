<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'university') {
    header('Location: ../login.php');
    exit;
}

$university_id = $_SESSION['user_id'];

// Handle mark as read
if (isset($_POST['mark_read'])) {
    $notif_id = intval($_POST['mark_read']);
    $stmt = $conn->prepare("UPDATE university_notifications SET is_read = 1 WHERE id = ? AND university_id = ?");
    $stmt->bind_param("ii", $notif_id, $university_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch notifications
$stmt = $conn->prepare("SELECT * FROM university_notifications WHERE university_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $university_id);
$stmt->execute();
$result = $stmt->get_result();
$notifications = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>University Notifications</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', Arial, sans-serif;
    background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%);
    min-height: 100vh;
    margin: 0;
}
.container {
    max-width: 800px;
    margin: 40px auto;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(60,51,132,0.15);
    padding: 40px 32px;
}
.header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 24px;
}
.header i {
    font-size: 36px;
    color: #e67e22;
}
.header h2 {
    color: #3c3384;
    margin: 0;
}
.back-btn {
    display: inline-block;
    color: #3c3384;
    font-weight: 600;
    text-decoration: none;
    margin-bottom: 16px;
}
.back-btn:hover {
    color: #e67e22;
}
.notification {
    border-left: 5px solid #e67e22;
    background: #f9f9f9;
    padding: 16px;
    margin-bottom: 16px;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(60,51,132,0.1);
    transition: transform 0.2s;
}
.notification:hover {
    transform: translateY(-3px);
}
.notification.unread {
    background: #fff4e0;
}
.notification small {
    color: #777;
}
.mark-btn {
    background: #3c3384;
    color: #fff;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.9rem;
    cursor: pointer;
}
.mark-btn:hover {
    background: #e67e22;
}
</style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    <div class="header">
        <i class="fa-solid fa-bell"></i>
        <h2>Notifications</h2>
    </div>

    <?php if (count($notifications) > 0): ?>
        <?php foreach ($notifications as $notif): ?>
            <div class="notification <?= $notif['is_read'] ? '' : 'unread' ?>">
                <p><?= htmlspecialchars($notif['message']) ?></p>
                <small><i class="fa-regular fa-clock"></i> <?= $notif['created_at'] ?></small>
                <?php if (!$notif['is_read']): ?>
                    <form method="post" style="margin-top:8px;">
                        <button class="mark-btn" name="mark_read" value="<?= $notif['id'] ?>">Mark as Read</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align:center;color:#666;">No notifications yet.</p>
    <?php endif; ?>
</div>
</body>
</html>
