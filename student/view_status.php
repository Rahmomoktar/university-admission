<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}
$user_id = $_SESSION['user_id'];
$applications = [];
$stmt = $conn->prepare('SELECT program, document, status FROM applications WHERE user_id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($program, $document, $status);
while ($stmt->fetch()) {
    $applications[] = ['program' => $program, 'document' => $document, 'status' => $status];
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Status</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Poppins', Arial, sans-serif; background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%); min-height: 100vh; }
        .status-container { max-width: 600px; margin: 60px auto; background: #fff; border-radius: 16px; box-shadow: 0 8px 32px rgba(60,51,132,0.15); padding: 40px 32px; }
        h2 { color: #3c3384; text-align: center; margin-bottom: 18px; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        th, td { padding: 12px 8px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #e67e22; color: #fff; }
        tr:last-child td { border-bottom: none; }
        .status-pending { color: #e67e22; font-weight: 600; }
        .status-approved { color: #3c3384; font-weight: 600; }
        .status-rejected { color: #540000ff; font-weight: 600; }
    </style>
</head>
<body>
    <div class="status-container">
        <h2><i class="fa-solid fa-eye"></i> Application Status</h2>
        <table>
            <tr>
                <th>Program</th>
                <th>Document</th>
                <th>Status</th>
            </tr>
            <?php foreach ($applications as $app): ?>
            <tr>
                <td><?= htmlspecialchars($app['program']) ?></td>
                <td><a href="../uploads/<?= htmlspecialchars($app['document']) ?>" target="_blank">View</a></td>
                <td class="status-<?= strtolower($app['status']) ?>"><?= htmlspecialchars($app['status']) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($applications)): ?>
            <tr><td colspan="3">No applications found.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
