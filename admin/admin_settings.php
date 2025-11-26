<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role']!=='admin'){ 
    header('Location: ../login.php'); 
    exit; 
}
$full_name = $_SESSION['full_name'] ?? '';

$message = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $new_name = trim($_POST['full_name'] ?? '');
    $new_pass = trim($_POST['password'] ?? '');
    if($new_name){
        $stmt = $conn->prepare("UPDATE users SET full_name=? WHERE id=?");
        $stmt->bind_param('si',$new_name,$_SESSION['user_id']);
        $stmt->execute(); $stmt->close();
        $_SESSION['full_name']=$new_name;
    }
    if($new_pass){
        $hashed = password_hash($new_pass,PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param('si',$hashed,$_SESSION['user_id']);
        $stmt->execute(); $stmt->close();
    }
    $message='Profile updated successfully!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Settings</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: 'Poppins', Arial, sans-serif;
    background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%);
    min-height: 100vh;
}
.container {
    max-width: 600px;
    margin: 40px auto;
    padding: 30px 32px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(60,51,132,0.15);
    position: relative;
}
h2 {
    color: #3c3384;
    text-align: center;
    margin-bottom: 20px;
}
form {
    display: flex;
    flex-direction: column;
    gap: 18px;
    margin-top: 20px;
}
input {
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 1rem;
}
button {
    padding: 12px;
    background: #3c3384;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1rem;
}
button:hover { background: #e67e22; }
.message {
    text-align: center;
    color: #3c3384;
    font-weight: 600;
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
.back-btn:hover { background: #2a225c; }
</style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    <h2><i class="fa-solid fa-cogs"></i> Settings</h2>
    <?php if($message): ?><div class="message"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    <form method="post">
        <input type="text" name="full_name" placeholder="Full Name" value="<?= htmlspecialchars($full_name) ?>" required>
        <input type="password" name="password" placeholder="New Password (leave empty to keep)">
        <button type="submit"><i class="fa-solid fa-save"></i> Save Changes</button>
    </form>
</div>
</body>
</html>
