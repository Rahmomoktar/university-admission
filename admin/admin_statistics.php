<?php
session_start();
require_once '../includes/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role']!=='admin'){ 
    header('Location: ../login.php'); 
    exit; 
}

// Last 12 months labels
$months = [];
for($i=11;$i>=0;$i--){
    $months[] = date('M Y', strtotime("-$i months"));
}

// Initialize monthly data
$users_count = $unis_count = $apps_count = array_fill(0,12,0);

// Monthly Users
$user_result = $conn->query("SELECT MONTH(created_at) as month, COUNT(*) as c FROM users WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH) GROUP BY MONTH(created_at)");
while($row=$user_result->fetch_assoc()){
    $users_count[$row['month']-1] = (int)$row['c'];
}

// Monthly Universities
$uni_result = $conn->query("SELECT MONTH(created_at) as month, COUNT(*) as c FROM universities WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH) GROUP BY MONTH(created_at)");
while($row=$uni_result->fetch_assoc()){
    $unis_count[$row['month']-1] = (int)$row['c'];
}

// Monthly Applications
$app_result = $conn->query("SELECT MONTH(created_at) as month, COUNT(*) as c FROM applications WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH) GROUP BY MONTH(created_at)");
while($row=$app_result->fetch_assoc()){
    $apps_count[$row['month']-1] = (int)$row['c'];
}

// Totals
$total_users = array_sum($users_count);
$total_unis = array_sum($unis_count);
$total_apps = array_sum($apps_count);

// Total activity per month
$total_activity = array_map(function($u,$uni,$app){ return $u+$uni+$app;}, $users_count, $unis_count, $apps_count);

// Highlight max
$max_users = max($users_count);
$max_unis = max($unis_count);
$max_apps = max($apps_count);

// Top 10 universities by applicants
$top_unis = [];
$top_query = $conn->query("
    SELECT u.name, COUNT(a.id) AS applicants_count 
    FROM universities u
    LEFT JOIN applications a ON a.university_id = u.id
    GROUP BY u.id
    ORDER BY applicants_count DESC
    LIMIT 10
");
while($row = $top_query->fetch_assoc()){
    $top_unis[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Statistics</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {
    margin: 0;
    font-family: 'Poppins', Arial, sans-serif;
    background: linear-gradient(135deg,#3c3384 0%,#e67e22 100%);
    min-height: 100vh;
}
.container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 20px 30px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
}
h2, h3 { color:#3c3384; margin-bottom:20px; }
.back-btn {
    display:inline-block;
    margin-bottom:20px;
    padding:8px 18px;
    background:#3c3384;
    color:#fff;
    border-radius:6px;
    text-decoration:none;
    transition: background 0.2s;
}
.back-btn:hover {  background: #ff8000ff; }
.stats-summary {
    display:flex;
    justify-content:center;
    gap:30px;
    margin-bottom:40px;
    font-weight:600;
    color:#3c3384;
}
.stats-summary div { 
    background:#f0f0f0; 
    padding:16px 24px; 
    border-radius:12px; 
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    flex:1;
    text-align:center;
}
.chart-card {
    background:#f9f9f9;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 20px rgba(0,0,0,0.1);
    margin-bottom:40px;
}
.canvas-container { position: relative; height:400px; width:100%; }
.table-card {
    background:#f9f9f9;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 20px rgba(0,0,0,0.1);
    margin-bottom:40px;
}
table { width:100%; border-collapse:collapse; margin-top:10px; }
table th, table td { padding:10px; border:1px solid #ddd; text-align:left; }
table th { background:#3c3384; color:#fff; }
</style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    <h2><i class="fa-solid fa-chart-bar"></i> System Statistics</h2>

    <div class="stats-summary">
        <div>Users: <?= $total_users ?></div>
        <div>Universities: <?= $total_unis ?></div>
        <div>Applications: <?= $total_apps ?></div>
    </div>

    <!-- Monthly Activity Chart -->
    <div class="chart-card">
        <h3>Monthly Activity (Users, Universities, Applications)</h3>
        <div class="canvas-container">
            <canvas id="statsChart"></canvas>
        </div>
    </div>

    <!-- Top Universities Table -->
    <div class="table-card">
        <h3>Top 10 Universities by Applicants</h3>
        <table>
            <tr>
                <th>University</th>
                <th>Number of Applicants</th>
            </tr>
            <?php foreach($top_unis as $uni): ?>
            <tr>
                <td><?= htmlspecialchars($uni['name']) ?></td>
                <td><?= $uni['applicants_count'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- Top Universities Chart -->
    <div class="chart-card">
        <h3>Top Universities Chart</h3>
        <div class="canvas-container">
            <canvas id="topUnisChart"></canvas>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('statsChart').getContext('2d');
new Chart(ctx,{
    data:{
        labels: <?= json_encode($months) ?>,
        datasets:[
            {
                type:'bar',
                label:'Users',
                data: <?= json_encode($users_count) ?>,
                backgroundColor: <?= json_encode(array_map(fn($v)=>$v==$max_users?'#28a745':'#3c3384',$users_count)) ?>
            },
            {
                type:'bar',
                label:'Universities',
                data: <?= json_encode($unis_count) ?>,
                backgroundColor: <?= json_encode(array_map(fn($v)=>$v==$max_unis?'#ffc107':'#e67e22',$unis_count)) ?>
            },
            {
                type:'bar',
                label:'Applications',
                data: <?= json_encode($apps_count) ?>,
                backgroundColor: <?= json_encode(array_map(fn($v)=>$v==$max_apps?'#dc3545':'#540000ff',$apps_count)) ?>
            },
            {
                type:'line',
                label:'Total Activity',
                data: <?= json_encode($total_activity) ?>,
                borderColor:'#1f77b4',
                borderWidth:3,
                fill:false,
                tension:0.3,
                pointRadius:5
            }
        ]
    },
    options:{
        responsive:true,
        interaction:{ mode:'index', intersect:false },
        plugins:{ legend:{ position:'top', labels:{ font:{ size:14 } } }, tooltip:{ mode:'index', intersect:false } },
        scales:{
            y:{ beginAtZero:false, min:1, ticks:{ font:{ size:13 } }, grid:{ color:'#e0e0e0' } },
            x:{ ticks:{ font:{ size:13 } }, grid:{ display:false } }
        }
    }
});

const ctx2 = document.getElementById('topUnisChart').getContext('2d');
new Chart(ctx2,{
    type:'bar',
    data:{
        labels: <?= json_encode(array_column($top_unis,'name')) ?>,
        datasets:[{
            label:'Applicants',
            data: <?= json_encode(array_column($top_unis,'applicants_count')) ?>,
            backgroundColor:'#e67e22'
        }]
    },
    options:{
        indexAxis:'y',
        responsive:true,
        plugins:{ legend:{ display:false } },
        scales:{ x:{ beginAtZero:true } }
    }
});
</script>
</body>
</html>
