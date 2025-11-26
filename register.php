
<?php
require_once 'includes/db.php';
session_start();

$full_name = $email = $password = "";
// Allow preselecting role via ?role=student|university|admin
$role = '';
$next = '';
if (isset($_GET['next'])) $next = $_GET['next'];
if (isset($_POST['role'])) {
    $role = $_POST['role'];
} elseif (isset($_GET['role']) && in_array($_GET['role'], ['student','university'])) {
    $role = $_GET['role'];
}
$full_nameErr = $emailErr = $passwordErr = "";
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = $_POST['role'] ?? '';

    $valid_roles = ['student', 'university'];
    if (!in_array($role, $valid_roles)) {
        die("Invalid user role selected.");
    }

    if (empty($full_name)) {
        $full_nameErr = "Full Name is required.";
    }
    if (empty($email)) {
        $emailErr = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format.";
    }
    if (empty($password)) {
        $passwordErr = "Password is required.";
    } elseif (strlen($password) < 6) {
        $passwordErr = "Password must be at least 6 characters.";
    }

    if (empty($full_nameErr) && empty($emailErr) && empty($passwordErr)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        try {
            if ($role === 'admin') {
                $admin_check = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
                $admin_row = $admin_check->fetch_assoc();
                if ($admin_row['count'] > 0) {
                    $full_nameErr = "Only one admin account is allowed.";
                } else {
                    $stmt = $conn->prepare('INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)');
                    $stmt->bind_param('ssss', $full_name, $email, $hashed_password, $role);
                    $stmt->execute();
                    $_SESSION['user_id'] = $stmt->insert_id;
                    $_SESSION['full_name'] = $full_name;
                    $_SESSION['role'] = $role;
                    $stmt->close();
                    header('Location: welcome.php');
                    exit;
                }
            } else {
                $stmt = $conn->prepare('INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('ssss', $full_name, $email, $hashed_password, $role);
                $stmt->execute();
                $new_user_id = $stmt->insert_id;
                $_SESSION['user_id'] = $new_user_id;
                $_SESSION['full_name'] = $full_name;
                $_SESSION['role'] = $role;
                $stmt->close();

                // Automatically create university record if role is university
                if ($role === 'university') {
                    $stmt2 = $conn->prepare('INSERT INTO universities (id, name) VALUES (?, ?)');
                    $stmt2->bind_param('is', $new_user_id, $full_name);
                    $stmt2->execute();
                    $stmt2->close();
                    // Redirect to settings.php for profile editing
                    header('Location: university/settings.php');
                    exit;
                } else {
                    // After student registration, if next is a safe internal path (starts with student/), go there
                    if (!empty($next) && strpos($next, 'student/') === 0) {
                        header('Location: ' . $next);
                        exit;
                    }
                    header('Location: welcome.php');
                    exit;
                }
            }
        } catch (Exception $e) {
            $full_nameErr = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <style>
    body {
        display: flex;
        height: 100vh;
        margin: 0;
        background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%);
        justify-content: center;
        align-items: center;
        font-family: 'Poppins', sans-serif;
    }
    .container {
        display: flex;
        width: 80%;
        max-width: 1000px;
        background: #ffffffff;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(60,51,132,0.15);
        overflow: hidden;
        height: 90%;
    }
    .left-section {
        background: #3c3384;
        color: #ffe7c3;
        flex: 1;
        display: flex;
        flex-direction: column;
        padding: 40px 30px;
        position: relative;
    }
    .left-section img {
        width: 70%;
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
    }
    .left-section h1 {
        font-size: 32px;
        margin-bottom: 15px;
        z-index: 1;
         color: #ffffffff;
    }

    .left-section h2 {
        font-size: 32px;
        margin-bottom: 15px;
        margin-left: 4.2rem;
        margin-top: -0.6rem;
         color: #ffffffff;
    }


    
    .left-section p {
        font-size: 16px;
        margin-bottom: 10px;
        z-index: 1;
    }
    .right-section {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 40px 30px;
        background: #fff4ebff;
        position: relative;
    }
    .right-section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('./img/register-bg.png') no-repeat center center/cover;
        opacity: 0.08;
        z-index: 0;
    }
    .signup-box {
        width: 100%;
        max-width: 350px;
        position: relative;
        z-index: 1;
    }
    .signup-box h2 {
        font-size: 28px;
        color: #3c3384;
        margin-bottom: 10px;
    }
    .signup-box p {
        font-size: 16px;
        color: #3c3384;
        margin-bottom: 20px;
    }
    .input-group {
        position: relative;
        margin-bottom: 18px;
    }
    .input-group i {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: #3c3384;
        font-size: 18px;
    }
    .signup-box input,
    .signup-box select {
        width: 100%;
        padding: 12px 44px;
        border: 1px solid #ccc;
        border-radius: 12px;
        font-size: 16px;
        background: #f5f5f5;
        transition: all 0.3s;
    }
    .signup-box input:focus,
    .signup-box select:focus {
        border-color: #e67e22;
        box-shadow: 0 4px 12px rgba(230,126,34,0.2);
        outline: none;
        background: #fff;
    }
    .signup-box button {
        width: 100%;
        padding: 12px;
        margin: 15px 0;
        border: none;
        cursor: pointer;
        border-radius: 12px;
        font-size: 16px;
        background: #3c3384;
        color: white;
        font-weight: 600;
        transition: all 0.3s;
    }
    .signup-box button:hover {
        background: #e67e22;
        box-shadow: 0 4px 12px rgba(230,126,34,0.3);
    }
    .error {
        color: #e74c3c;
        font-size: 14px;
        margin-top: 5px;
        padding: 5px 10px;
        border-radius: 8px;
      
    }
    .success {
        color: #2ecc71;
        font-size: 14px;
        margin-bottom: 10px;
    }
    label {
        font-weight: 500;
        margin-bottom: 5px;
        display: block;
        color: #3c3384;
    }
    .signup-box a {
        color: #3c3384;
        text-decoration: none;
        font-weight: 500;
    }
    .signup-box a:hover {
        text-decoration: underline;
    }
</style>

</head>
<body>
    <div class="container">
       <div class="left-section">
    <img src="./img/istockphoto-667834852-612x612-removebg-preview.png" alt="Register" />
    <h1>Connect Students with </h1>
    <h2>Universities</h2>
    <p>✔ Explore available universities and programs</p>
    <p>✔ Submit applications and track your status</p>
    <p>✔ Receive updates and notifications instantly</p>
</div>
        <div class="right-section">
            <div class="signup-box">
                <h2 style="text-align: center;">Register</h2>
                <p>Join us to get started and explore all the amazing features</p>
                <?php
                if ($successMessage) {
                    echo "<p class='success'>$successMessage</p>";
                }
                ?>
                <form method="post" action="">
                    <div class="input-group">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="full_name" value="<?= htmlspecialchars($full_name) ?>" placeholder="Full Name" />
                    </div>
                    <span class="error"><?= $full_nameErr ?? "" ?></span>
                    <div class="input-group">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="Email Address" />
                    </div>
                    <span class="error"><?= $emailErr ?? "" ?></span>
                    <div class="input-group">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" placeholder="Password" />
                    </div>
                    <span class="error"><?= $passwordErr ?? "" ?></span>
                    <label for="role" style="color:black;">I am a:</label>
                    <div class="input-group">
                        <i class="fa-solid fa-user-tag"></i>
                        <select name="role" id="role" required>
                            <option value="student" <?= $role == "student" ? "selected" : "" ?>>Student</option>
                            <option value="university" <?= $role == "university" ? "selected" : "" ?>>University</option>
                            <!-- admin option removed - admins are created manually -->
                        </select>
                    </div>
                   
                    <button type="submit">Register</button>
                </form>
                
            </div>
        </div>
    </div>
</body>
</html>
