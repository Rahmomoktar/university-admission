<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}
$full_name = $_SESSION['full_name'] ?? 'Student';

// Fetch universities and programs
$sql = "
SELECT 
    u.id AS university_id, u.name AS university_name, u.location, 
    p.id AS program_id, p.program_name 
FROM universities u 
LEFT JOIN programs p ON u.id = p.university_id 
ORDER BY u.name";
$result = $conn->query($sql);

$universities = [];
while ($row = $result->fetch_assoc()) {
    $universities[$row['university_id']]['name'] = $row['university_name'];
    $universities[$row['university_id']]['location'] = $row['location'];
    $universities[$row['university_id']]['programs'][] = [
        'id' => $row['program_id'],
        'name' => $row['program_name']
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Explore Universities</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #3c3384, #e67e22);
    margin: 0;
    padding: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

.container {
    max-width: 800px;
    width: 95%;
    margin: 50px auto;
    background: #fff;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    animation: fadeIn 0.6s ease-in-out;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}

h1 {
    color: #3c3384;
    text-align: center;
    margin-bottom: 30px;
    font-weight: 600;
}

.university {
    background: #fdfdfd;
    border-radius: 16px;
    padding: 20px 25px;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.university:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

.university h2 {
    color: #3c3384;
    margin: 0 0 5px;
    font-size: 1.4rem;
    font-weight: 600;
}

.university p {
    color: #555;
    font-size: 0.95rem;
    margin: 5px 0 15px;
}

.program {
    background: #ffffff;
    padding: 12px 16px;
    margin: 10px 0;
    border-radius: 10px;
    border-left: 5px solid #e67e22;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.2s ease;
}

.program:hover {
    background: #fafafa;
    transform: scale(1.02);
}

.program span {
    font-weight: 500;
    color: #3c3384;
}

.apply-btn {
    background: #e67e22;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 8px 18px;
    cursor: pointer;
    transition: 0.25s;
    font-weight: 500;
}

.apply-btn:hover {
    background: #3c3384;
    transform: translateY(-1px);
}

.back-btn {
    display: inline-block;
    background: #3c3384;
    color: #fff;
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    margin-bottom: 25px;
    transition: 0.25s;
    font-weight: 500;
}

.back-btn:hover {
    background: #e67e22;
    transform: translateY(-2px);
}

p {
    color: #777;
    font-size: 0.95rem;
    text-align: center;
}
</style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back</a>
    <h1>Explore Universities</h1>

    <?php if (count($universities) > 0): ?>
        <?php foreach ($universities as $uid => $uni): ?>
            <div class="university">
                <h2><?= htmlspecialchars($uni['name']) ?></h2>
                <p><strong>Location:</strong> <?= htmlspecialchars($uni['location'] ?? 'N/A') ?></p>

                <?php if (!empty($uni['programs'][0]['name'])): ?>
                    <?php foreach ($uni['programs'] as $prog): ?>
                        <div class="program">
                            <span><?= htmlspecialchars($prog['name']) ?></span>
                            <form action="apply.php" method="GET" style="margin:0;">
                                <input type="hidden" name="university_id" value="<?= $uid ?>">
                                <input type="hidden" name="program_id" value="<?= $prog['id'] ?>">
                                <button type="submit" class="apply-btn">Apply</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No programs available.</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No universities found.</p>
    <?php endif; ?>
</div>
</body>
</html>
