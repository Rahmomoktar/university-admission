<?php
session_start();
require_once '../includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'university') {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$university_id = (int)$_SESSION['user_id'];

// Status counts
$status_counts = ['Pending'=>0,'Accepted'=>0,'Rejected'=>0];
$stmt = $conn->prepare("SELECT status, COUNT(*) as total FROM applications WHERE university_id=? GROUP BY status");
$stmt->bind_param('i', $university_id);
$stmt->execute();
$res = $stmt->get_result();
while($row = $res->fetch_assoc()) $status_counts[$row['status']] = (int)$row['total'];
$stmt->close();

// Programs counts
$program_counts = [];
$stmt = $conn->prepare("SELECT p.program_name, COUNT(*) as total FROM applications a JOIN programs p ON a.program_id=p.id WHERE a.university_id=? GROUP BY a.program_id");
$stmt->bind_param('i', $university_id);
$stmt->execute();
$res = $stmt->get_result();
while($row=$res->fetch_assoc()) $program_counts[$row['program_name']] = (int)$row['total'];
$stmt->close();

// Trend last 7 days
$trend_labels = [];
$trend_data = [];
for($i=6;$i>=0;$i--){
    $date = date('Y-m-d', strtotime("-$i days"));
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM applications WHERE university_id=? AND DATE(created_at)=?");
    $stmt->bind_param('is', $university_id, $date);
    $stmt->execute();
    $count = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();
    $trend_labels[] = $date;
    $trend_data[] = (int)$count;
}

// Scholarship requests
$scholarship = ['Yes'=>0,'No'=>0];
$stmt = $conn->prepare("SELECT scholarship_request, COUNT(*) as total FROM applications WHERE university_id=? GROUP BY scholarship_request");
$stmt->bind_param('i', $university_id);
$stmt->execute();
$res = $stmt->get_result();
while($row=$res->fetch_assoc()) $scholarship[$row['scholarship_request']] = (int)$row['total'];
$stmt->close();

echo json_encode([
    'status' => [ (int)$status_counts['Pending'], (int)$status_counts['Accepted'], (int)$status_counts['Rejected'] ],
    'program_labels' => array_keys($program_counts),
    'program_data' => array_values($program_counts),
    'trend_labels' => $trend_labels,
    'trend_data' => $trend_data,
    'scholarship' => [ (int)$scholarship['Yes'], (int)$scholarship['No'] ]
]);
