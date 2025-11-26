<?php
session_start();
require_once '../includes/db.php';

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Get university id
if (!isset($_GET['id'])) {
    header('Location: universities.php');
    exit;
}

$uni_id = intval($_GET['id']);
$message = '';
$errors = [];

// Fetch current university data
$stmt = $conn->prepare("SELECT * FROM universities WHERE id = ?");
$stmt->bind_param("i", $uni_id);
$stmt->execute();
$result = $stmt->get_result();
$university = $result->fetch_assoc();
$stmt->close();

if (!$university) {
    header('Location: universities.php');
    exit;
}

// Handle form submission (name/location)
if (isset($_POST['update_university'])) {
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);

    if (empty($name)) $errors[] = "Name is required.";
    if (empty($location)) $errors[] = "Location is required.";

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE universities SET name=?, location=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $location, $uni_id);
        $stmt->execute();
        $stmt->close();
        $message = "University updated successfully!";
        $university['name'] = $name;
        $university['location'] = $location;
    }
}

// Handle status change via GET (approve/reject)
if (isset($_GET['status']) && in_array($_GET['status'], ['approved','rejected'])) {
    $new_status = $_GET['status'];
    $stmt = $conn->prepare("UPDATE universities SET status=? WHERE id=?");
    $stmt->bind_param("si", $new_status, $uni_id);
    $stmt->execute();
    $stmt->close();

    // Add notification if status changed
    $notif_msg = $new_status === 'approved' ? "Your university has been approved by the admin." :
                 "Your university has been rejected by the admin.";
    $stmt2 = $conn->prepare("INSERT INTO university_notifications (university_id, message) VALUES (?, ?)");
    $stmt2->bind_param("is", $uni_id, $notif_msg);
    $stmt2->execute();
    $stmt2->close();

    $message = "University status updated to " . ucfirst($new_status);
    $university['status'] = $new_status;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit University</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', Arial, sans-serif;
    background: linear-gradient(135deg,#3c3384 0%,#e67e22 100%);
    margin: 0;
    min-height: 100vh;
}
.container {
    max-width: 600px;
    margin: 50px auto;
    background: #fff;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(60,51,132,0.15);
}
h2 { text-align: center; color: #3c3384; margin-bottom: 20px; }
.back-btn {
    display: inline-block;
    margin-bottom: 20px;
    padding: 8px 18px;
    background: #3c3384;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
}
.back-btn:hover { background: #2a225c; }
form label { display: block; margin: 12px 0 6px; font-weight: 600; }
form input {
    width: 100%;
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
form button {
    margin-top: 20px;
    padding: 10px 20px;
    background: #3c3384;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
form button:hover { background: #2a225c; }
.message { color: green; margin-bottom: 12px; text-align: center; }
.status-buttons {
    margin-top: 20px;
    display: flex;
    gap: 12px;
    justify-content: center;
}
.status-buttons a {
    text-decoration: none;
    padding: 12px;
    border-radius: 50%;
    color: #fff;
    font-size: 1.2rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 50px;
    height: 50px;
}
.approve { background: #28a745; }
.approve:hover { background: #1e7e34; }
.reject { background: #dc3545; }
.reject:hover { background: #b02a37; }
.current-status {
    text-align: center;
    margin-top: 10px;
    font-weight: bold;
    font-size: 1rem;
}
</style>
</head>
<body>
<div class="container">
    <a href="universities.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back to Universities</a>
    <h2>Edit University</h2>

    <?php if($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <?php if($errors): ?>
        <div class="errors" style="color:red;">
            <ul>
            <?php foreach($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <label for="name">University Name</label>
        <input type="text" name="name" id="name" value="<?= htmlspecialchars($university['name']) ?>">

        <label for="location">Location</label>
        <input type="text" name="location" id="location" value="<?= htmlspecialchars($university['location']) ?>">

       
    </form>

    <div class="current-status">Current Status: <strong><?= ucfirst($university['status']) ?></strong></div>
    <div class="status-buttons">
        <a href="edit_university.php?id=<?= $uni_id ?>&status=approved" class="approve" title="Approve"><i class="fa-solid fa-check"></i></a>
        <a href="edit_university.php?id=<?= $uni_id ?>&status=rejected" class="reject" title="Reject"><i class="fa-solid fa-xmark"></i></a>
    </div>
</div>
</body>
</html>
