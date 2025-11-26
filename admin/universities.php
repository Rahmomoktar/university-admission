<?php
session_start();
require_once '../includes/db.php';

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Fetch all universities
$result = $conn->query("SELECT id, name, location, status FROM universities ORDER BY id DESC");
$universities = $result->fetch_all(MYSQLI_ASSOC);

$full_name = $_SESSION['full_name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Universities</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: 'Poppins', Arial, sans-serif;
    background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%);
    min-height: 100vh;
}
.container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 30px 32px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(60,51,132,0.15);
}
h2 {
    color: #3c3384;
    text-align: center;
    margin-bottom: 20px;
}
.welcome {
    font-size: 1rem;
    color: #e67e22;
    text-align: center;
    margin-bottom: 24px;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}
th {
    background: #e67e22;
    color: #fff;
}
a.button {
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    color: #fff;
    margin-right: 4px;
    transition: background 0.2s;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
a.edit { background: #3c3384; }
a.edit:hover { background: #2a225c; }
a.delete { background: #e67e22; }
a.delete:hover { background: #c6691c; }
a.approve { background: #28a745; }
a.approve:hover { background: #1e7e34; }
a.reject { background: #dc3545; }
a.reject:hover { background: #b02a37; }
.back-btn {
    display: inline-block;
    margin-bottom: 20px;
    padding: 8px 18px;
    background: #3c3384;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.2s;
}
.back-btn:hover { background: #2a225c; }
.status-badge {
    padding: 4px 8px;
    border-radius: 6px;
    color: #fff;
    font-weight: bold;
    font-size: 0.85rem;
}
.status-pending { background: #ffc107; }
.status-approved { background: #28a745; }
.status-rejected { background: #dc3545; }
</style>
</head>
<body>
<div class="container">
    <div class="welcome">Welcome, <?= htmlspecialchars($full_name) ?>!</div>
    <a href="dashboard.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    <h2><i class="fa-solid fa-university"></i> Manage Universities</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Location</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php foreach($universities as $uni): ?>
        <tr>
            <td><?= $uni['id'] ?></td>
            <td><?= htmlspecialchars($uni['name']) ?></td>
            <td><?= htmlspecialchars($uni['location']) ?></td>
            <td>
                <span class="status-badge status-<?= $uni['status'] ?>"><?= ucfirst($uni['status']) ?></span>
            </td>
            <td>
                <?php if($uni['status'] === 'pending'): ?>
                    <a class="button approve" href="approve_university.php?id=<?= $uni['id'] ?>" title="Approve">
                        <i class="fa-solid fa-check"></i>
                    </a>
                    <a class="button reject" href="reject_university.php?id=<?= $uni['id'] ?>" title="Reject">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                <?php endif; ?>
                <a class="button edit" href="edit_university.php?id=<?= $uni['id'] ?>" title="Edit">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>
                <a class="button delete" href="delete_university.php?id=<?= $uni['id'] ?>" onclick="return confirm('Are you sure?')" title="Delete">
                    <i class="fa-solid fa-trash"></i>
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
