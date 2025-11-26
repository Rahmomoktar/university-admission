<?php
session_start();
require_once '../includes/db.php';

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

$student_id = $_SESSION['user_id'];
$success = "";
$error = "";

// Fetch student info
$stmt = $conn->prepare("SELECT full_name, email, phone, address FROM users WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $password = $_POST['password'];

    if ($full_name && $email) {
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, phone=?, address=?, password=? WHERE id=?");
            $stmt->bind_param("sssssi", $full_name, $email, $phone, $address, $hashed_password, $student_id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, phone=?, address=? WHERE id=?");
            $stmt->bind_param("ssssi", $full_name, $email, $phone, $address, $student_id);
        }

        if ($stmt->execute()) {
            $_SESSION['full_name'] = $full_name;
            header("Location: dashboard.php?updated=1");
            exit;
        } else {
            $error = "Something went wrong. Try again.";
        }
        $stmt->close();
    } else {
        $error = "Name and email are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Profile</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%);
    margin: 0;
    min-height: 100vh;
}
.container {
    max-width: 600px;
    margin: 60px auto;
    background: #fff;
    border-radius: 18px;
    padding: 40px 30px;
    box-shadow: 0 8px 32px rgba(60,51,132,0.15);
}
h2 {
    color: #3c3384;
    text-align: center;
    margin-bottom: 20px;
}
.back-link {
    display: inline-block;
    margin-bottom: 16px;
    color: #3c3384;
    font-weight: 600;
    text-decoration: none;
}
.back-link:hover {
    color: #e67e22;
}
form {
    display: flex;
    flex-direction: column;
    gap: 14px;
}
label {
    color: #3c3384;
    font-weight: 600;
}
input[type="text"], input[type="email"], input[type="password"] {
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 1rem;
}
button {
    background: linear-gradient(90deg, #e67e22 60%, #3c3384 100%);
    color: #fff;
    border: none;
    padding: 12px;
    border-radius: 8px;
    font-size: 1rem;
    cursor: pointer;
    font-weight: 600;
    margin-top: 8px;
}
button:hover {
    background: linear-gradient(90deg, #3c3384 60%, #e67e22 100%);
}
.success {
    color: green;
    text-align: center;
    margin-bottom: 10px;
}
.error {
    color: red;
    text-align: center;
    margin-bottom: 10px;
}
</style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    <h2><i class="fa-solid fa-user"></i> My Profile</h2>

    <?php if ($success): ?><div class="success"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>

    <form method="post">
        <label>Full Name:</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($student['full_name'] ?? '') ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($student['email'] ?? '') ?>" required>

        <label>Phone:</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($student['phone'] ?? '') ?>">

        <label>Address:</label>
        <input type="text" name="address" value="<?= htmlspecialchars($student['address'] ?? '') ?>">

        <label>New Password (optional):</label>
        <input type="password" name="password" placeholder="Enter new password if you want to change">

        <button type="submit"><i class="fa-solid fa-save"></i> Update Profile</button>
    </form>
</div>
</body>
</html>
