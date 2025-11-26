<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/includes/db.php'; // fixed path

$message = "";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $msg = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$subject || !$msg) {
        $errors[] = "⚠️ All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "⚠️ Invalid email address.";
    } else {
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, subject, message, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssss", $name, $email, $subject, $msg);

        if ($stmt->execute()) {
            $message = "✅ Your message has been sent successfully!";
            $name = $email = $subject = $msg = '';
        } else {
            $errors[] = "❌ Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #3c3384, #e67e22);
    margin:0;
    padding:0;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    color:#333;
}
.container {
    width:95%;
    max-width:450px;
    background:#fff;
    border-radius:18px;
    padding:20px 30px;
    box-shadow:0 12px 40px rgba(0,0,0,0.12);
}
h2 {
    text-align:center;
    font-size:2rem;
    color:#3c3384;
    margin-bottom:25px;
}
input, textarea {
    width:95%;
    padding:14px;
    margin-bottom:15px;
    border-radius:12px;
    border:1px solid #ddd;
    font-size:1rem;
    outline:none;
}
input:focus, textarea:focus {
    border-color:#3c3384;
    box-shadow:0 0 6px rgba(60,51,132,0.2);
}
button {
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:#3c3384;
    color:#fff;
    font-size:1.1rem;
    font-weight:600;
    cursor:pointer;
    transition:all 0.3s ease;
}
button:hover {
    background:#2a2564;
}
.success, .error {
    text-align:center;
    padding:12px;
    border-radius:12px;
    margin-bottom:15px;
    font-weight:500;
}
.success { background:#d1fae5; color:#065f46; border:1px solid #a7f3d0; }
.error { background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; }
.back-btn {
    display:inline-block;
    margin-bottom:20px;
    color:#e67e22;
    text-decoration:none;
    font-weight:600;
}
.back-btn:hover { text-decoration:underline; }
</style>
</head>
<body>
<div class="container">
    <a href="index.php" class="back-btn"><i class="fa fa-arrow-left"></i> Back to Dashboard</a>
    <h2>Contact Us</h2>

    <?php if (!empty($message)) echo "<p class='success'>{$message}</p>"; ?>
    <?php foreach($errors as $e) echo "<p class='error'>{$e}</p>"; ?>

    <form method="post">
        <input type="text" name="name" placeholder="Your Name" value="<?= htmlspecialchars($name ?? '') ?>" required>
        <input type="email" name="email" placeholder="Your Email" value="<?= htmlspecialchars($email ?? '') ?>" required>
        <input type="text" name="subject" placeholder="Subject" value="<?= htmlspecialchars($subject ?? '') ?>" required>
        <textarea name="message" placeholder="Your Message" rows="6" required><?= htmlspecialchars($msg ?? '') ?></textarea>
        <button type="submit"><i class="fa fa-paper-plane"></i> Send Message</button>
    </form>
</div>
</body>
</html>
