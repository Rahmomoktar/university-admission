<?php
session_start();
require_once '../includes/db.php';

// ✅ Only admin allowed
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// ✅ Handle delete
if (isset($_POST['delete_id'])) {
    $delete_id = (int) $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    // Alert + success sound + redirect
    echo "<script>
        var audio = new Audio('https://www.soundjay.com/buttons/sounds/button-3.mp3');
        audio.play();
        alert('✅ Message deleted successfully.');
        window.location.href = 'view_contacts.php';
    </script>";
    exit;
}

// ✅ Fetch all contact messages
$contacts = [];
$result = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
if ($result) {
    $contacts = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Contact Messages</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #3c3384 0%, #e67e22 100%);
    margin:0;
    padding:0;
}
.container {
    max-width: 1000px;
    margin: 50px auto;
    background: #fff;
    padding: 30px 40px;
    border-radius: 18px;
    box-shadow: 0 12px 40px rgba(0,0,0,0.15);
}
h2 {
    text-align: center;
    color: #3c3384;
    margin-bottom: 20px;
    font-size: 28px;
}
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    color: #e67e22;
    font-weight: 600;
    margin-bottom: 20px;
    transition: 0.3s;
}
.back-btn:hover { color: #cf711f; }
.search-box {
    text-align: right;
    margin-bottom: 20px;
}
.search-box input {
    width: 300px;
    padding: 10px 14px;
    border: 1px solid #ccc;
    border-radius: 12px;
    font-size: 1rem;
    transition: 0.3s;
}
.search-box input:focus {
    border-color: #3c3384;
    box-shadow: 0 0 10px rgba(60,51,132,0.2);
    outline: none;
}
table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}
th {
    background: #3c3384;
    color: #fff;
    text-transform: uppercase;
    font-size: 13px;
    padding: 14px;
    letter-spacing: 0.5px;
}
td {
    padding: 12px 14px;
    border-bottom: 1px solid #eee;
    font-size: 15px;
    vertical-align: top;
}
tr:hover { background: #f2f2f7; }
.delete-btn {
    background: #e74c3c;
    border: none;
    color: white;
    padding: 6px 10px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
    margin-left: 2rem;
}
.delete-btn:hover { background: #c0392b; }
.no-data {
    text-align: center;
    padding: 30px;
    color: #888;
    font-size: 1.1rem;
}
</style>
<script>
function confirmDelete(id) {
    if (confirm("Are you sure you want to delete this message?")) {
        document.getElementById('deleteForm-' + id).submit();
    }
}
function filterTable() {
    const searchInput = document.getElementById("searchInput").value.toLowerCase();
    const rows = document.querySelectorAll("tbody tr");
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchInput) ? "" : "none";
    });
}
</script>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="back-btn"><i class="fa fa-arrow-left"></i> Back to Dashboard</a>
    <h2><i class="fa fa-envelope"></i> Contact Messages</h2>

    <div class="search-box">
        <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="🔍 Search by name, email or subject...">
    </div>

    <?php if (empty($contacts)): ?>
        <div class="no-data">No messages received yet.</div>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th><i class="fa fa-user"></i> Name</th>
                <th><i class="fa fa-envelope"></i> Email</th>
                <th><i class="fa fa-tag"></i> Subject</th>
                <th><i class="fa fa-comment"></i> Message</th>
                <th><i class="fa fa-clock"></i> Date</th>
                <th><i class="fa fa-trash"></i> Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($contacts as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['name']) ?></td>
                <td><?= htmlspecialchars($c['email']) ?></td>
                <td><?= htmlspecialchars($c['subject']) ?></td>
                <td><?= nl2br(htmlspecialchars($c['message'])) ?></td>
                <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($c['created_at']))) ?></td>
                <td>
                    <form id="deleteForm-<?= $c['id'] ?>" method="post" style="display:inline;">
                        <input type="hidden" name="delete_id" value="<?= $c['id'] ?>">
                        <button type="button" class="delete-btn" onclick="confirmDelete(<?= $c['id'] ?>)">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
</body>
</html>
