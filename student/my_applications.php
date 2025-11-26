<?php
session_start();
require_once '../includes/db.php';

// Only students
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

$student_id = $_SESSION['user_id'];

// Fetch all applications of this student
$applications = [];
$stmt = $conn->prepare("
    SELECT a.id, u.name AS university_name, p.program_name, a.document, a.status
    FROM applications a
    JOIN universities u ON a.university_id = u.id
    JOIN programs p ON a.program_id = p.id
    WHERE a.student_id = ?
    ORDER BY a.created_at DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$stmt->bind_result($app_id, $university_name, $program_name, $document, $status);

while ($stmt->fetch()) {
    $applications[] = [
        'id' => $app_id,
        'university' => $university_name,
        'program' => $program_name,
        'document' => $document,
        'status' => $status
    ];
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Applications</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { margin:0; font-family:'Poppins', Arial, sans-serif; background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%); }
.container { max-width: 900px; margin: 60px auto; background:#fff; border-radius:16px; padding:40px 32px; box-shadow:0 8px 32px rgba(60,51,132,0.15);}
h2 { text-align:center; color:#3c3384; margin-bottom:24px; }
table { width:100%; border-collapse: collapse; margin-top:18px; }
th, td { padding:12px 8px; border-bottom:1px solid #eee; text-align:left; }
th { background:#e67e22; color:#fff; }
.status-Pending { color: #e67e22; font-weight: 600; }
.status-Accepted { color: #3c3384; font-weight: 600; }
.status-Rejected { color: #540000ff; font-weight: 600; }
a.view-doc { color:#007bff; text-decoration:none; }
a.view-doc:hover { text-decoration:underline; }
.back-btn { display:inline-block; margin-bottom:18px; padding:10px 18px; background:#3c3384; color:#fff; border-radius:6px; text-decoration:none; transition:background 0.2s;}
.back-btn:hover { background:#e67e22;}
</style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    <h2><i class="fa-solid fa-file-lines"></i> My Applications</h2>
    <table>
        <tr>
            <th>University</th>
            <th>Program</th>
            <th>Document</th>
            <th>Status</th>
        </tr>
        <?php if(!empty($applications)): ?>
            <?php foreach($applications as $app): ?>
            <tr>
                <td><?= htmlspecialchars($app['university']) ?></td>
                <td><?= htmlspecialchars($app['program']) ?></td>
                <td>
                    <?php if($app['document']): ?>
                        <a class="view-doc" href="../uploads/<?= htmlspecialchars($app['document']) ?>" target="_blank">View</a>
                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
                <td class="status-<?= htmlspecialchars($app['status']) ?>"><?= htmlspecialchars($app['status']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4" style="text-align:center;">No applications found.</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
