<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}
$full_name = $_SESSION['full_name'] ?? 'Student';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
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
    color: #3c3384;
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
    color: #e67e22;
    margin-bottom: 12px;
}
.card-title {
    font-size: 1.1rem;
    color: #3c3384;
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
        <i class="fa-solid fa-graduation-cap"></i>
        <h1>Student Dashboard</h1>
    </div>

    <!-- Welcome Message -->
    <div class="welcome">Welcome, <?= htmlspecialchars($full_name) ?>!</div>

    <!-- Dashboard Cards -->
    <div class="dashboard-cards">


     <a href="apply.php" class="card">
            <i class="fa-solid fa-arrow-up-right-dots"></i>
            <div class="card-title">Apply University</div>
            <div class="card-desc">Start your university application process here.</div>
        </a>
        

        <a href="notifications.php" class="card">
            <i class="fa-solid fa-bell"></i>
            <div class="card-title">Notifications</div>
            <div class="card-desc">Check updates and important messages.</div>
        </a>

        <a href="profile.php" class="card">
            <i class="fa-solid fa-user"></i>
            <div class="card-title">Profile</div>
            <div class="card-desc">Edit your personal information and settings.</div>
        </a>

        <a href="explore_universities.php" class="card">
            <i class="fa-solid fa-university"></i>
            <div class="card-title">Explore Universities</div>
            <div class="card-desc">Browse available universities and programs.</div>
        </a>

        <a href="my_applications.php" class="card">
            <i class="fa-solid fa-file-alt"></i>
            <div class="card-title">My Applications</div>
            <div class="card-desc">View and manage your university applications.</div>
        </a>


         <a href="student_feedback.php" class="card">
    <i class="fa-solid fa-comments"></i>
    <div class="card-title">Student Feedback</div>
    <div class="card-desc">View the feedback and status of your university applications.</div>
</a>


       
    </div>
</div>
</body>
</html>
