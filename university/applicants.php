<?php
session_start();
require_once '../includes/db.php';

// Only university users
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'university') {
    header('Location: ../login.php');
    exit;
}

$university_id = $_SESSION['user_id'];

// Handle Approve/Reject action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'], $_POST['action'])) {
    $app_id = (int)$_POST['app_id'];
    $action = $_POST['action'] === 'approve' ? 'Accepted' : 'Rejected';

    // Update application status
    $stmt = $conn->prepare('UPDATE applications SET status=? WHERE id=? AND university_id=?');
    $stmt->bind_param('sii', $action, $app_id, $university_id);
    $stmt->execute();
    $stmt->close();

    // Get student_id for this application
    $stmt2 = $conn->prepare('SELECT student_id FROM applications WHERE id=?');
    $stmt2->bind_param('i', $app_id);
    $stmt2->execute();
    $stmt2->bind_result($student_id);
    $stmt2->fetch();
    $stmt2->close();

    // Insert notification for student
    $message = "Your application has been {$action}.";
    $stmt3 = $conn->prepare('INSERT INTO notifications (user_id, message) VALUES (?, ?)');
    $stmt3->bind_param('is', $student_id, $message);
    $stmt3->execute();
    $stmt3->close();

    header('Location: applicants.php');
    exit;
}

// Filters
$status_filter = $_GET['status'] ?? '';
$search = trim($_GET['search'] ?? '');

// Fetch applications with all fields
$query = "
SELECT 
    a.id,
    u.full_name AS student_name,
    p.program_name,
    a.document,
    a.transcript,
    a.photo,
    a.previous_institution,
    a.qualification,
    a.gpa,
    a.year_of_completion,
    a.intake,
    a.study_mode,
    a.personal_statement,
    a.scholarship_request,
    a.status
FROM applications a
JOIN users u ON a.student_id = u.id
JOIN programs p ON a.program_id = p.id
WHERE a.university_id = ?
";

$params = [$university_id];
$types = "i";

if ($status_filter && in_array($status_filter, ['Pending','Accepted','Rejected'])) {
    $query .= " AND a.status=?";
    $types .= "s";
    $params[] = $status_filter;
}

if ($search) {
    $query .= " AND (u.full_name LIKE ? OR p.program_name LIKE ?)";
    $types .= "ss";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
}

$query .= " ORDER BY a.created_at DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$applications = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Applicants</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { margin:0; font-family:'Poppins', Arial, sans-serif; background: linear-gradient(135deg,#3c3384 0%,#e67e22 100%);}
.container { max-width: 1100px; margin:60px auto; background:#fff; border-radius:16px; padding:30px; box-shadow:0 8px 32px rgba(60,51,132,0.15);}
h2 { text-align:center; color:#3c3384; margin-bottom:24px; }
table { width:100%; border-collapse: collapse; margin-top:18px; }
th, td { padding:10px 8px; border-bottom:1px solid #eee; text-align:left; vertical-align: middle;}
th { background:#e67e22; color:#fff; }
.status-Pending { color:#e67e22; font-weight:600; }
.status-Accepted { color:#3c3384; font-weight:600; }
.status-Rejected { color:#540000ff; font-weight:600; }
a.view-doc { color:#007bff; text-decoration:none; margin-right:5px; }
a.view-doc:hover { text-decoration:underline; }
.back-btn { display:inline-block; margin-bottom:18px; padding:8px 18px; background:#3c3384; color:#fff; border-radius:6px; text-decoration:none; transition:0.2s;}
.back-btn:hover { background:#e67e22;}
.action-btn { padding:6px 8px; border-radius:6px; border:none; cursor:pointer; margin-right:2px; transition:0.2s; }
.approve { background:#3c3384; color:#fff; }
.reject { background:#e67e22; color:#fff; }
.action-btn:hover { opacity:0.9; }
form { display:inline; margin:0; }
.filter-form { margin-bottom:20px; display:flex; gap:12px; flex-wrap:wrap; }
.filter-form select, .filter-form input { padding:6px 10px; border-radius:6px; border:1px solid #ccc; }
.filter-form button { padding:6px 14px; border:none; border-radius:6px; background:#3c3384; color:#fff; cursor:pointer; transition:0.2s; }
.filter-form button:hover { background:#e67e22; }
img.photo { width:60px; height:60px; object-fit:cover; border-radius:50%; }
</style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    <h2><i class="fa-solid fa-users"></i> Applicants</h2>

    <!-- Filter/Search Form -->
    <form class="filter-form" method="get">
        <select name="status">
            <option value="">All Statuses</option>
            <option value="Pending" <?= $status_filter==='Pending'?'selected':'' ?>>Pending</option>
            <option value="Accepted" <?= $status_filter==='Accepted'?'selected':'' ?>>Accepted</option>
            <option value="Rejected" <?= $status_filter==='Rejected'?'selected':'' ?>>Rejected</option>
        </select>
        <input type="text" name="search" placeholder="Search by student or program" value="<?= htmlspecialchars($search) ?>">
        <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
    </form>

    <table>
        <tr>
            <th>Photo</th>
            <th>Student</th>
            <th>Previous School</th>
            <th>Qualification</th>
            <th>GPA</th>
            <th>Year</th>
            <th>Program</th>
            <th>Documents</th>
            <th>Study Mode</th>
            <th>Scholarship</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php if(!empty($applications)): ?>
            <?php foreach($applications as $app): ?>
            <tr>
                <td>
                    <?php if($app['photo']): ?>
                        <img class="photo" src="../uploads/<?= htmlspecialchars($app['photo']) ?>" alt="Photo">
                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($app['student_name']) ?></td>
                <td><?= htmlspecialchars($app['previous_institution']) ?></td>
                <td><?= htmlspecialchars($app['qualification']) ?></td>
                <td><?= htmlspecialchars($app['gpa']) ?></td>
                <td><?= htmlspecialchars($app['year_of_completion']) ?></td>
                <td><?= htmlspecialchars($app['program_name']) ?></td>
                <td>
                    <?php if($app['document']): ?>
                        <a class="view-doc" href="../uploads/<?= htmlspecialchars($app['document']) ?>" target="_blank">Doc</a>
                    <?php endif; ?>
                    <?php if($app['transcript']): ?>
                        <a class="view-doc" href="../uploads/<?= htmlspecialchars($app['transcript']) ?>" target="_blank">Transcript</a>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($app['study_mode']) ?></td>
                <td><?= htmlspecialchars($app['scholarship_request']) ?></td>
                <td class="status-<?= htmlspecialchars($app['status']) ?>"><?= htmlspecialchars($app['status']) ?></td>
                <td>
                    <?php if($app['status'] === 'Pending'): ?>
                        <form method="post">
                            <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                            <button class="action-btn approve" name="action" value="approve" type="submit">Approve</button>
                            <button class="action-btn reject" name="action" value="reject" type="submit">Reject</button>
                        </form>
                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="12" style="text-align:center;">No applicants found.</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
