<?php
require_once 'includes/db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare('SELECT id, name, description, location FROM universities WHERE id=?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$uni = $res->fetch_assoc();
$stmt->close();
if(!$uni){
    header('Location: explore_universities.php');
    exit;
}

// fetch programs
$stmt = $conn->prepare('SELECT id, program_name FROM programs WHERE university_id=? ORDER BY program_name ASC');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$programs = [];
while($p=$res->fetch_assoc()) $programs[]=$p;
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?= htmlspecialchars($uni['name']) ?> - Profile</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    color: #333;
    background: linear-gradient(135deg, #3c3384, #e67e22);
    margin: 0;
    padding: 0;
}
.container {
    max-width: 900px;
    margin: 60px auto;
    padding: 25px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 30px 40px rgba(0,0,0,0.08);
    animation: fadeIn 0.8s ease-in-out;
}
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 3px solid #e5e5e5;
    padding-bottom: 15px;
    margin-bottom: 25px;
}
.header h2 {
    margin: 0;
    color: #3c3384;
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}
.header div small {
    color: #777;
}
.card {
    background: #fafafa;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 10px 15px 20px rgba(0,0,0,0.05);
    margin-bottom: 25px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}
.card h3 {
    margin-top: 0;
    color: #3c3384;
    font-size: 1.3rem;
    border-left: 5px solid #e67e22;
    padding-left: 10px;
}
.programs {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 15px;
    margin-top: 16px;
}
.prog {
    background: #fff;
    border-radius: 12px;
    padding: 15px;
    text-align: center;
    border: 1px solid #2b4cd3bd;
    transition: all 0.3s ease;
    font-weight: 500;
    color: #3c3384;
}
.prog:hover {
    background: #3c3384;
    color: #fff;
    transform: scale(1.03);
}
.apply-btn, .back {
    display: inline-block;
    padding: 10px 16px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}
.apply-btn {
    background: #3c3384;
    color: #fff;
}
.apply-btn:hover {
    background: #2a2564;
}
.back {
    background: #e67e22;
    color: #fff;
}
.back:hover {
    background: #c96c1d;
}
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(20px);}
  to {opacity: 1; transform: translateY(0);}
}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h2><?= htmlspecialchars($uni['name']) ?></h2>
            <small><?= htmlspecialchars($uni['location']) ?></small>
        </div>
        <div>
            <a class="back" href="explore_universities.php"><i class="fa fa-arrow-left"></i> Back</a>
        </div>
    </div>

   <div class="card">
    <h3>About</h3>
    <p style="color:#444; line-height:1.7;"><?= nl2br(htmlspecialchars($uni['description'])) ?></p>
    <?php 
    if (session_status() !== PHP_SESSION_ACTIVE) session_start(); 
    $loginUrl = 'login.php?next=' . urlencode('student/apply.php?university_id=' . $uni['id']);
    ?>
    <a class="apply-btn" href="<?= $loginUrl ?>">
       <i class="fa fa-lock"></i> Login or Register to Apply
    </a>
</div>

    <div class="card">
        <h3>Programs</h3>
        <div class="programs">
            <?php if(empty($programs)): ?>
                <div style="color:#777; text-align:center;">No programs available yet.</div>
            <?php else: ?>
                <?php foreach($programs as $p): ?>
                    <div class="prog"><?= htmlspecialchars($p['program_name']) ?></div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
