<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
$full_name = $_SESSION['full_name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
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
        .card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .card {
            background: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(60,51,132,0.08);
            padding: 28px 20px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
            cursor: pointer;
        }
        .card:hover {
            transform: translateY(-7px);
            box-shadow: 0 10px 25px rgba(60,51,132,0.18);
            background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%);
            color: #fff;
        }
        .card i {
            font-size: 32px;
            color: inherit;
            margin-bottom: 12px;
            transition: color 0.3s ease;
        }
        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: inherit;
            transition: color 0.3s ease;
        }
        .card-desc {
            font-size: 0.98rem;
            color: inherit;
            transition: color 0.3s ease;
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
    <form method="post" action="../logout.php" style="display:inline;">
        <button class="logout-btn" type="submit"><i class="fa-solid fa-sign-out"></i> Logout</button>
    </form>

    <div class="dashboard-header">
        <i class="fa-solid fa-user-shield"></i>
        <h1>Admin Dashboard</h1>
    </div>

    <div class="welcome">Welcome, <?= htmlspecialchars($full_name) ?>!</div>

    <div class="dashboard-cards">
        <a href="manage_users.php" class="card-link">
            <div class="card">
                <i class="fa-solid fa-users"></i>
                <div class="card-title">Manage Users</div>
                <div class="card-desc">View, edit, and manage all users.</div>
            </div>
        </a>

        <a href="universities.php" class="card-link">
            <div class="card">
                <i class="fa-solid fa-university"></i>
                <div class="card-title">Universities</div>
                <div class="card-desc">Manage university profiles and admissions.</div>
            </div>
        </a>

        <a href="admin_statistics.php" class="card-link">
            <div class="card">
                <i class="fa-solid fa-chart-bar"></i>
                <div class="card-title">Statistics</div>
                <div class="card-desc">View system statistics and analytics.</div>
            </div>
        </a>

        <a href="admin_settings.php" class="card-link">
            <div class="card">
                <i class="fa-solid fa-cogs"></i>
                <div class="card-title">Settings</div>
                <div class="card-desc">System configuration and preferences.</div>
            </div>
        </a>

        <a href="view_contacts.php" class="card-link">
    <div class="card">
        <i class="fa-solid fa-address-book"></i>
        <div class="card-title">View Contacts</div>
        <div class="card-desc">View messages and feedback sent by users.</div>
    </div>
</a>

    </div>
</div>
</body>
</html>
