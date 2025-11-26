<?php
session_start();
require_once '../includes/db.php';

// Only university users can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'university') {
    header('Location: ../login.php');
    exit;
}

$university_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'] ?? 'University User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>University Dashboard</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: 'Poppins', Arial, sans-serif;
    background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%);
    min-height: 100vh;
}
.dashboard-container {
    max-width: 900px;
    margin: 40px auto;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(60,51,132,0.15);
    padding: 40px 32px;
    position: relative;
}
.dashboard-header {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 32px;
}
.dashboard-header i {
    font-size: 36px;
    color: #e67e22;
}
.dashboard-header h1 {
    font-size: 2.2rem;
    color: #3c3384;
    margin: 0;
}
.welcome {
    font-size: 1.2rem;
    color: #e67e22;
    margin-bottom: 24px;
}
.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 24px;
}
.card {
    background: #f9f9f9;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(60,51,132,0.08);
    padding: 28px 20px;
    text-align: center;
    transition: box-shadow 0.2s, transform 0.2s;
    cursor: pointer;
    text-decoration: none;
}
.card:hover {
    box-shadow: 0 4px 16px rgba(60,51,132,0.18);
    transform: translateY(-4px);
}
.card i {
    font-size: 32px;
    color: #3c3384;
    margin-bottom: 12px;
}
.card-title {
    font-size: 1.1rem;
    color: #e67e22;
    margin-bottom: 8px;
    font-weight: 600;
}
.card-desc {
    font-size: 0.98rem;
    color: #555;
}
.logout-btn {
    position: absolute;
    top: 32px;
    right: 32px;
    background: #e67e22;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 10px 22px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.2s;
}
.logout-btn:hover {
    background: #3c3384;
}
</style>
</head>
<body>
<div class="dashboard-container">

    <!-- Logout Button -->
    <form method="post" action="../logout.php" style="display:inline;">
        <button class="logout-btn" type="submit"><i class="fa-solid fa-sign-out"></i> Logout</button>
    </form>

    <!-- Header -->
    <div class="dashboard-header">
        <i class="fa-solid fa-university"></i>
        <h1>University Dashboard</h1>
    </div>

    <!-- Welcome -->
    <div class="welcome">Welcome, <?= htmlspecialchars($full_name) ?>!</div>

    <!-- Cards -->
    <div class="dashboard-cards">
        <a href="applicants.php" class="card">
            <i class="fa-solid fa-users"></i>
            <div class="card-title">Applicants</div>
            <div class="card-desc">View and manage student applications to your university.</div>
        </a>

        <a href="notifications.php" class="card">
            <i class="fa-solid fa-bell"></i>
            <div class="card-title">Notifications</div>
            <div class="card-desc">Check updates and important messages.</div>
        </a>

        <a href="settings.php" class="card">
            <i class="fa-solid fa-cogs"></i>
            <div class="card-title">Settings</div>
            <div class="card-desc">Edit university profile and admission settings.</div>
        </a>

        <a href="statistics.php" class="card">
            <i class="fa-solid fa-chart-line"></i>
            <div class="card-title">Statistics</div>
            <div class="card-desc">View application statistics and analytics.</div>
        </a>

        <a href="programs.php" class="card">
            <i class="fa-solid fa-book"></i>
            <div class="card-title">Manage Programs</div>
            <div class="card-desc">Create, update, and delete programs offered by your university.</div>
        </a>
    </div>
</div>
</body>
</html>
