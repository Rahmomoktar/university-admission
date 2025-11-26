<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    exit;
}

$student_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT message, is_read, DATE_FORMAT(created_at,'%Y-%m-%d %H:%i') as created_at FROM notifications WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
while($row = $result->fetch_assoc()){
    $notifications[] = $row;
}

$stmt->close();
echo json_encode($notifications);
