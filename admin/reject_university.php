<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // 1. Update status to rejected
    $stmt = $conn->prepare("UPDATE universities SET status='rejected' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // 2. Add notification
    $message = "Your university has been rejected by the admin.";
    $stmt2 = $conn->prepare("INSERT INTO university_notifications (university_id, message) VALUES (?, ?)");
    $stmt2->bind_param("is", $id, $message);
    $stmt2->execute();
    $stmt2->close();
}

header("Location: universities.php");
exit;
?>
