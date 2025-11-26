<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header('Location: login.php');
    exit;
}
$full_name = $_SESSION['full_name'] ?? 'User';
$role = $_SESSION['role'];
// Determine dashboard path
if ($role === 'student') {
    $dashboard = 'student/dashboard.php';
} elseif ($role === 'university') {
    $dashboard = 'university/dashboard.php';
} elseif ($role === 'admin') {
    $dashboard = 'admin/dashboard.php';
} else {
    $dashboard = 'login.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome!</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .welcome-container {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(60,51,132,0.15);
            padding: 48px 36px;
            text-align: center;
            max-width: 420px;
        }
        .welcome-container i {
            font-size: 54px;
            color: #e67e22;
            margin-bottom: 18px;
        }
        .welcome-container h1 {
            font-size: 2.1rem;
            color: #3c3384;
            margin-bottom: 12px;
        }
        .welcome-container p {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 28px;
        }
        .dashboard-btn {
            background: #e67e22;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 14px 38px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .dashboard-btn:hover {
            background: #3c3384;
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <i class="fa-solid fa-hand-sparkles"></i>
        <h1>Welcome, <?= htmlspecialchars($full_name) ?>!</h1>
        <p>Your account has been created successfully.<br>Click below to continue to your dashboard.</p>
        <form method="get" action="<?= $dashboard ?>">
            <button class="dashboard-btn" type="submit">Go to Dashboard</button>
        </form>
    </div>
</body>
</html>
