<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role']!=='admin'){
    header('Location: ../login.php'); 
    exit;
}

// Fetch users
$result = $conn->query("SELECT id, full_name, email, role FROM users ORDER BY id DESC");
$users = $result->fetch_all(MYSQLI_ASSOC);
$full_name = $_SESSION['full_name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users</title>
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
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(60,51,132,0.15);
    padding: 30px 32px;
    position: relative;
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
    padding: 6px 14px;
    border-radius: 6px;
    text-decoration: none;
    color: #fff;
    margin-right: 4px;
    transition: background 0.2s;
}
a.edit {
    background: #3c3384;
}
a.edit:hover {
    background: #2a225c;
}
a.delete {
    background: #e67e22;
}
a.delete:hover {
    background: #c6691c;
}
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
.back-btn:hover {
    background: #2a225c;
}
</style>
</head>
<body>
<div class="container">
    <div class="welcome">Welcome, <?= htmlspecialchars($full_name) ?>!</div>
    <a href="dashboard.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    <h2><i class="fa-solid fa-users"></i> Manage Users</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
        <?php foreach($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['full_name']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= $user['role'] ?></td>
            <td>
                
                <a class="button delete" href="delete_user.php?id=<?= $user['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
