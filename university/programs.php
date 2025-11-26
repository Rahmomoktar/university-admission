<?php
session_start();
require_once '../includes/db.php';

// Only university users can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'university') {
    header('Location: ../login.php');
    exit;
}

$university_id = $_SESSION['user_id'];

// Handle add or update program
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['program_name'])) {
    $program_name = trim($_POST['program_name']);
    if ($program_name !== '') {
        if (isset($_POST['program_id']) && $_POST['program_id'] != '') {
            // Update existing program
            $program_id = intval($_POST['program_id']);
            $stmt = $conn->prepare('UPDATE programs SET program_name=? WHERE id=? AND university_id=?');
            $stmt->bind_param('sii', $program_name, $program_id, $university_id);
            $stmt->execute();
            $stmt->close();
        } else {
            // Add new program
            $stmt = $conn->prepare('INSERT INTO programs (university_id, program_name) VALUES (?, ?)');
            $stmt->bind_param('is', $university_id, $program_name);
            $stmt->execute();
            $stmt->close();
        }
    }
    header('Location: programs.php');
    exit;
}

// Handle delete program
if (isset($_GET['delete'])) {
    $program_id = intval($_GET['delete']);
    $stmt = $conn->prepare('DELETE FROM programs WHERE id = ? AND university_id = ?');
    $stmt->bind_param('ii', $program_id, $university_id);
    $stmt->execute();
    $stmt->close();
    header('Location: programs.php');
    exit;
}

// Handle edit program
$edit_program = null;
if (isset($_GET['edit'])) {
    $program_id = intval($_GET['edit']);
    $stmt = $conn->prepare('SELECT id, program_name FROM programs WHERE id = ? AND university_id = ?');
    $stmt->bind_param('ii', $program_id, $university_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_program = $result->fetch_assoc();
    $stmt->close();
}

// Fetch all programs
$stmt = $conn->prepare('SELECT id, program_name FROM programs WHERE university_id = ?');
$stmt->bind_param('i', $university_id);
$stmt->execute();
$result = $stmt->get_result();
$programs = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Programs</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', Arial, sans-serif;
    background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%);
    min-height: 100vh;
    margin: 0;
}
.container {
    max-width: 650px;
    margin: 48px auto;
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 8px 32px rgba(60,51,132,0.18);
    padding: 48px 38px 38px 38px;
    position: relative;
}
.header-row {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 18px;
}
.header-row i {
    font-size: 36px;
    color: #e67e22;
}
h2 {
    color: #3c3384;
    margin-bottom: 0;
    font-size: 2rem;
}
.back-link {
    display: inline-block;
    margin-bottom: 18px;
    color: #3c3384;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s;
}
.back-link:hover {
    color: #e67e22;
}
.form-section {
    background: #f9f9f9;
    border-radius: 10px;
    padding: 24px 20px 18px 20px;
    margin-bottom: 32px;
    box-shadow: 0 2px 8px rgba(60,51,132,0.08);
}
form {
    display: flex;
    gap: 12px;
    align-items: center;
}
input[type="text"] {
    flex: 1;
    padding: 12px 16px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 1.08rem;
    background: #fff;
    transition: border 0.2s;
}
input[type="text"]:focus {
    border-color: #3c3384;
    outline: none;
}
button {
    background: linear-gradient(90deg, #e67e22 60%, #3c3384 100%);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 12px 28px;
    font-size: 1.08rem;
    cursor: pointer;
    transition: background 0.2s;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(60,51,132,0.08);
}
button:hover {
    background: linear-gradient(90deg, #3c3384 60%, #e67e22 100%);
}
.programs-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 8px;
    background: #f9f9f9;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(60,51,132,0.08);
}
.programs-table th, .programs-table td {
    padding: 14px 12px;
    border-bottom: 1px solid #eee;
    text-align: left;
    font-size: 1.05rem;
}
.programs-table th {
    background: #e67e22;
    color: #fff;
    font-weight: 600;
    letter-spacing: 0.5px;
}
.programs-table tr:last-child td {
    border-bottom: none;
}
.action-btn {
    color: #e67e22;
    text-decoration: none;
    margin-right: 10px;
    font-size: 1.08rem;
    transition: color 0.2s;
    border: none;
    background: none;
    cursor: pointer;
    padding: 0;
}
.action-btn:hover {
    color: #3c3384;
}
.empty-row td {
    text-align: center;
    color: #888;
    font-style: italic;
    padding: 24px 0;
}
</style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    <div class="header-row">
        <i class="fa-solid fa-book"></i>
        <h2>Manage Programs</h2>
    </div>

    <div class="form-section">
        <form method="post">
            <input type="hidden" name="program_id" value="<?= $edit_program['id'] ?? '' ?>">
            <input type="text" name="program_name" placeholder="Enter program name" value="<?= htmlspecialchars($edit_program['program_name'] ?? '') ?>" required>
            <button type="submit">
                <?php if($edit_program): ?>
                    <i class="fa-solid fa-save"></i> Update
                <?php else: ?>
                    <i class="fa-solid fa-plus"></i> Add
                <?php endif; ?>
            </button>
        </form>
    </div>

    <table class="programs-table">
        <tr>
            <th>Program Name</th>
            <th>Actions</th>
        </tr>
        <?php if (count($programs) > 0): ?>
            <?php foreach ($programs as $program): ?>
            <tr>
                <td><?= htmlspecialchars($program['program_name']) ?></td>
                <td>
                    <a href="?edit=<?= $program['id'] ?>" class="action-btn"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                    <a href="?delete=<?= $program['id'] ?>" class="action-btn" onclick="return confirm('Delete this program?')"><i class="fa-solid fa-trash"></i> Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr class="empty-row"><td colspan="2">No programs found. Add your first program above!</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
