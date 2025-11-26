<?php
session_start();
require_once 'includes/db.php';

$error = '';

// Capture next parameter (optional redirect after login)
$next = '';
if (isset($_GET['next'])) $next = $_GET['next'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    if (isset($_POST['next'])) $next = $_POST['next'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        // Redirect based on role
        if ($user['role'] === 'student') {
            // If next looks like a safe internal path (starts with student/), redirect there
            if (!empty($next) && strpos($next, 'student/') === 0) {
                header('Location: ' . $next);
                exit;
            }
            header("Location: student/dashboard.php");
            exit;
        } elseif ($user['role'] === 'university') {
            header("Location: university/dashboard.php");
            exit;
        } elseif ($user['role'] === 'admin') {
            header("Location: admin/dashboard.php");
            exit;
        } else {
            $error = "Unrecognized user role.";
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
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
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(60,51,132,0.15);
        overflow: hidden;
        height: 90%;
    }
    .left-section {
        background: #3c3384;
        color: #fff;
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
    }


    .left-section p {
        font-size: 16px;
        margin-bottom: 10px;
        z-index: 1;
        color: #ffe7c3;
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
    .signup-box input {
        width: 100%;
        padding: 12px 44px;
        border: 1px solid #ccc;
        border-radius: 12px;
        font-size: 16px;
        background: #f5f5f5;
        transition: all 0.3s;
    }
    .signup-box input:focus {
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
    .forgot-password {
        display: block;
        text-align: right;
        font-size: 14px;
        color: #3c3384;
        text-decoration: none;
        margin-bottom: 10px;
    }
    .forgot-password:hover {
        text-decoration: underline;
    }
    .error {
        color: #e74c3c;
        font-size: 14px;
        margin-top: 10px;
        padding: 10px;
        background: #fceaea;
        border-radius: 10px;
        border: 1px solid #f5c2c2;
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
    <h2 >Universities</h2>
    <p>✔ Explore available universities and programs</p>
    <p>✔ Submit applications and track your status</p>
    <p>✔ Receive updates and notifications instantly</p>
</div>
    <div class="right-section">
        <div class="signup-box">
            <h2 style="text-align: center;">Login</h2>
            <p>Welcome back! Let's continue where you left off</p>
            <?php if (!empty($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
                <?php if (isset($_GET['next'])): ?>
                    <input type="hidden" name="next" value="<?= htmlspecialchars($_GET['next']) ?>">
                <?php endif; ?>
                <div class="input-group">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>
                <div class="input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <a href="forgot_password.php" class="forgot-password">Forgot Password?</a>
                <button type="submit">Login</button>
            </form>
            <p style="color:black;">Don’t have an account? <a href="register.php" style="color:grey;">Join here</a></p>
        </div>
    </div>
</div>
</body>
</html>
