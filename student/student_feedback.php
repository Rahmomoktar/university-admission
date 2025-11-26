<?php
session_start();
require_once '../includes/db.php';

// ✅ Only students allowed
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
    header('Location: ../login.php');
    exit;
}

$student_id = $_SESSION['user_id'];
$message = "";
$errors = [];

// ✅ Fetch student's full_name + university_name
$stmt = $conn->prepare("
    SELECT a.full_name, u.name AS university_name
    FROM applications a
    LEFT JOIN universities u ON a.university_id = u.id
    WHERE a.student_id = ?
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    $errors[] = "Xogtaada lama helin. Fadlan hubi in profile-kaaga sax yahay.";
}

// ✅ Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errors)) {
    $feedback_text = trim($_POST['feedback'] ?? '');
    if (!empty($feedback_text)) {
        $student_name = $student['full_name'] ?? 'Unknown Student';
        $university_name = $student['university_name'] ?? 'Unknown University';

        $stmt = $conn->prepare("
            INSERT INTO feedbacks (student_name, university_name, feedback, created_at)
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->bind_param("sss", $student_name, $university_name, $feedback_text);

        if ($stmt->execute()) {
            $message = "✅ Feedback-kaaga waa la diiwaan geliyey!";
        } else {
            $errors[] = "❌ Database error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $errors[] = "⚠️ Fadlan qor feedback ka hor intaadan submit-gareynin.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Submit Feedback</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #3c3384, #e67e22);
    margin: 0;
    padding: 40px 0;
}
.container {
    max-width: 700px;
    margin: 0 auto;
    background: #fff;
    border-radius: 20px;
    padding: 30px 35px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.1);
    animation: fadeIn 0.8s ease-in-out;
}
.back-btn {
    display: inline-block;
    margin-bottom: 25px;
    padding: 10px 16px;
    background: #e67e22;
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}
.back-btn:hover {
    background: #c96c1d;
    background: #3c3384;
}
h2 {
    text-align: center;
    color: #3c3384;
    font-size: 1.9rem;
    margin-bottom: 25px;
}
textarea {
    width: 90%;
    padding: 18px;
    border-radius: 14px;
    border: 1.5px solid #d1d5db;
    font-size: 1rem;
    resize: vertical;
    min-height: 140px;
    outline: none;
    transition: all 0.3s ease;
}
textarea:focus {
    border-color: #3c3384;
    box-shadow: 0 0 8px rgba(59,50,132,0.25);
}
button {
    width: 95%;
    padding: 14px 0;
    margin-top: 15px;
    border: none;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    background: #3c3384;
    color: #fff;
    transition: all 0.3s ease;
}
button:hover {
    background: #ff9c75ff;
    transform: translateY(-2px);
}
.success, .error {
    text-align: center;
    padding: 12px 15px;
    border-radius: 12px;
    margin-bottom: 15px;
    font-weight: 500;
}
.success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
.error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="back-btn"><i class="fa fa-arrow-left"></i> Back to Dashboard</a>
    <h2>💬 Submit Your Feedback</h2>

    <?php if (!empty($message)): ?>
        <p class="success"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php foreach ($errors as $e): ?>
        <p class="error"><?= htmlspecialchars($e) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <textarea name="feedback" placeholder="Write your feedback here..." required></textarea>
        <button type="submit"><i class="fa fa-paper-plane"></i> Submit Feedback</button>
    </form>
</div>

</body>
</html>
