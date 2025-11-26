<?php
require_once 'includes/db.php';

// Fetch universities
$universities = $conn->query("SELECT id, name, description, location FROM universities ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Explore Universities</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
* {
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    min-height: 100vh;
    color: #333;
    background: linear-gradient(135deg, #3c3384, #e67e22);
}

.container {
    max-width: 900px;
    margin: 60px auto;
    padding: 30px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.15);
    animation: fadeIn 0.6s ease-in-out;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(15px);}
    to {opacity: 1; transform: translateY(0);}
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.header h1 {
    color: #3c3384;
    font-size: 1.8rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.view-btn {
    display: inline-block;
    padding: 6px 8px;
    border-radius: 10px;
    background: #e67e22;
    color: #fff;
    text-decoration: none;
    font-weight: 400;
    transition: all 0.3s ease;
}

.view-btn:hover {
    background: #3c3384;
    transform: translateY(-2px);
}

.search {
    margin: 18px 0 25px;
}

.search input {
    width: 100%;
    padding: 12px 16px;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.search input:focus {
    border-color: #3c3384;
    box-shadow: 0 0 8px rgba(60, 51, 132, 0.3);
    outline: none;
}

.card {
    background: #fff;
    padding: 22px;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.07);
    margin-bottom: 20px;
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.card h3 {
    margin: 0 0 8px;
    color: #3c3384;
    font-size: 1.3rem;
}

.card p {
    margin: 6px 0 10px;
    color: #555;
    line-height: 1.5;
    font-size: 0.95rem;
}

.card div[style*="color:#999"] {
    color: #999 !important;
    font-size: 0.9rem;
}

.programs {
    margin-top: 12px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.programs .prog {
    background: #f3f2ff;
    padding: 8px 14px;
    border-radius: 8px;
    color: #3c3384;
    font-weight: 500;
    font-size: 0.9rem;
    box-shadow: 0 3px 6px rgba(0,0,0,0.05);
    transition: all 0.2s ease;
}

.programs .prog:hover {
    background: #e7e3ff;
    transform: translateY(-1px);
}

.card .view-btn {
    margin-top: 15px;
    background: #3c3384;
    border: none;
    display: inline-block;
    text-align: center;
}

.card .view-btn:hover {
    background: #e67e22;
}

@media (max-width: 768px) {
    .container {
        padding: 20px;
    }
    .header h1 {
        font-size: 1.5rem;
    }
    .programs .prog {
        font-size: 0.85rem;
    }
}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1><i class="fa-solid fa-university"></i> Explore Universities</h1>
        <a href="index.php" class="view-btn">Back Home</a>
    </div>

    <div class="search">
        <input type="text" id="searchBox" placeholder="🔍 Search universities or programs...">
    </div>

    <div id="list">
    <?php while($u = $universities->fetch_assoc()): ?>
        <div class="card" data-name="<?= htmlspecialchars(strtolower($u['name'])) ?>">
            <h3><?= htmlspecialchars($u['name']) ?></h3>
            <div style="color:#999"><?= htmlspecialchars($u['location']) ?></div>
            <p><?= htmlspecialchars(substr($u['description'],0,240)) ?><?= strlen($u['description'])>240? '...':'' ?></p>
            <?php
                $stmt = $conn->prepare('SELECT id, program_name FROM programs WHERE university_id=? ORDER BY program_name ASC LIMIT 6');
                $stmt->bind_param('i', $u['id']);
                $stmt->execute();
                $res = $stmt->get_result();
                $programs = [];
                while($p = $res->fetch_assoc()) $programs[] = $p['program_name'];
                $stmt->close();
            ?>
            <div class="programs">
                <?php foreach($programs as $p): ?><div class="prog"><?= htmlspecialchars($p) ?></div><?php endforeach; ?>
            </div>
            <a class="view-btn" href="university_profile.php?id=<?= $u['id'] ?>">View Profile & Programs</a>
        </div>
    <?php endwhile; ?>
    </div>
</div>

<script>
const searchBox = document.getElementById('searchBox');
searchBox.addEventListener('input', function(){
    const q = this.value.trim().toLowerCase();
    document.querySelectorAll('#list .card').forEach(card=>{
        const name = card.dataset.name;
        card.style.display = (!q || name.includes(q)) ? '' : 'none';
    });
});
</script>
</body>
</html>
