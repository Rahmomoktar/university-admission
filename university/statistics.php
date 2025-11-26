<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'university') {
    header('Location: ../login.php');
    exit;
}

$university_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'] ?? 'University User';

// Status counts
$status_counts = ['Pending'=>0,'Accepted'=>0,'Rejected'=>0];
$res = $conn->query("SELECT status, COUNT(*) as total FROM applications WHERE university_id=$university_id GROUP BY status");
while($row = $res->fetch_assoc()) $status_counts[$row['status']] = (int)$row['total'];

// Program counts
$program_counts = [];
$res = $conn->query("SELECT p.program_name, COUNT(*) as total 
                     FROM applications a 
                     JOIN programs p ON a.program_id=p.id 
                     WHERE a.university_id=$university_id 
                     GROUP BY a.program_id");
while($row=$res->fetch_assoc()) $program_counts[$row['program_name']] = (int)$row['total'];

// Applications trend (last 7 days)
$trend_data=[];
for($i=6;$i>=0;$i--){
    $date=date('Y-m-d', strtotime("-$i days"));
    $count=$conn->query("SELECT COUNT(*) as total FROM applications WHERE university_id=$university_id AND DATE(created_at)='$date'")->fetch_assoc()['total'];
    $trend_data[$date]=$count;
}

// Scholarship requests
$scholarship_data=['Yes'=>0,'No'=>0];
$res = $conn->query("SELECT scholarship_request, COUNT(*) as total FROM applications WHERE university_id=$university_id GROUP BY scholarship_request");
while($row=$res->fetch_assoc()) $scholarship_data[$row['scholarship_request']] = (int)$row['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>University Statistics</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ece9f8, #f5f5f5);
    min-height: 100vh;
}

/* subtle background pattern */
body::before {
    content: "";
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background-image: radial-gradient(circle at 1px 1px, rgba(60,51,132,0.08) 1px, transparent 0);
    background-size: 40px 40px;
    z-index: 0;
}

.dashboard-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 25px;
    position: relative;
    z-index: 2;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}
.header h1 {
    color: #3c3384;
    font-size: 1.8rem;
    margin-bottom: 10px;
}
.actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}
button, .back-btn {
    background: #3c3384;
    border: none;
    color: #fff;
    padding: 10px 18px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    transition: 0.3s;
    text-decoration: none;
}
button:hover, .back-btn:hover {
    background: #2e2768;
}
.logout-btn {
    background: #e67e22;
}
.logout-btn:hover {
    background: #cf6a16;
}

/* Equal size cards */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    margin-top: 30px;
}
.card {
    background: linear-gradient(180deg, #ffffff, #f2f2fb);
    border-radius: 14px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    padding: 25px;
    text-align: center;
    transition: all 0.3s ease;
    min-height: 180px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.15);
}
.card i {
    font-size: 36px;
    color: #3c3384;
    margin-bottom: 10px;
}
.card h3 {
    color: #e67e22;
    margin-bottom: 8px;
}
.card p {
    color: #444;
    font-size: 1rem;
    font-weight: 500;
}

/* Equal charts grid */
.charts {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 25px;
    margin-top: 35px;
}
.chart-container {
    background: linear-gradient(180deg, #ffffff, #f6f6ff);
    border-radius: 14px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    padding: 20px;
    height: 360px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.chart-container h3 {
    text-align: center;
    color: #3c3384;
    margin-bottom: 10px;
    font-size: 1.1rem;
}
canvas {
    flex: 1;
}
</style>
</head>
<body>

<div class="dashboard-container">
    <div class="header">
        <h1><i class="fa-solid fa-chart-line"></i> University Statistics</h1>
        <div class="actions">
            <a href="dashboard.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
            <button id="refreshBtn"><i class="fa-solid fa-arrows-rotate"></i> Refresh</button>
            <form method="post" action="../logout.php" style="display:inline;">
                <button class="logout-btn"><i class="fa-solid fa-sign-out"></i> Logout</button>
            </form>
        </div>
    </div>

    <!-- Cards -->
    <div class="cards">
        <div class="card">
            <i class="fa-solid fa-hourglass-half"></i>
            <h3>Pending Applications</h3>
            <p id="pendingCount"><?= $status_counts['Pending'] ?></p>
        </div>
        <div class="card">
            <i class="fa-solid fa-check-circle"></i>
            <h3>Accepted Applications</h3>
            <p id="acceptedCount"><?= $status_counts['Accepted'] ?></p>
        </div>
        <div class="card">
            <i class="fa-solid fa-times-circle"></i>
            <h3>Rejected Applications</h3>
            <p id="rejectedCount"><?= $status_counts['Rejected'] ?></p>
        </div>
        <div class="card">
            <i class="fa-solid fa-book"></i>
            <h3>Total Programs</h3>
            <p id="programCount"><?= count($program_counts) ?></p>
        </div>
    </div>

    <!-- Charts -->
    <div class="charts">
        <div class="chart-container">
            <h3>Applications by Status</h3>
            <canvas id="statusChart"></canvas>
        </div>
        <div class="chart-container">
            <h3>Applications per Program</h3>
            <canvas id="programChart"></canvas>
        </div>
        <div class="chart-container">
            <h3>Applications Trend (Last 7 Days)</h3>
            <canvas id="trendChart"></canvas>
        </div>
        <div class="chart-container">
            <h3>Scholarship Requests</h3>
            <canvas id="scholarshipChart"></canvas>
        </div>
    </div>
</div>

<script>
let statusChart, programChart, trendChart, scholarshipChart;

function createCharts(initialData){
    const ctxStatus = document.getElementById('statusChart').getContext('2d');
    statusChart = new Chart(ctxStatus,{
        type:'doughnut',
        data:{ labels:['Pending','Accepted','Rejected'], datasets:[{ data: initialData.status, backgroundColor:['#f39c12','#3c3384','#e74c3c'] }] },
        options:{plugins:{legend:{position:'bottom'}}}
    });

    const ctxProgram = document.getElementById('programChart').getContext('2d');
    programChart = new Chart(ctxProgram,{
        type:'bar',
        data:{ labels: initialData.program_labels, datasets:[{ label:'Applications', data: initialData.program_data, backgroundColor:'#3c3384', borderRadius:6 }] },
        options:{indexAxis:'y', plugins:{legend:{display:false}}, scales:{x:{beginAtZero:true}}}
    });

    const ctxTrend = document.getElementById('trendChart').getContext('2d');
    trendChart = new Chart(ctxTrend,{
        type:'line',
        data:{ labels: initialData.trend_labels, datasets:[{ label:'Applications', data: initialData.trend_data, backgroundColor:'rgba(60,51,132,0.3)', borderColor:'#3c3384', fill:true, tension:0.4, pointBackgroundColor:'#e67e22', pointRadius:5 }] },
        options:{plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}}}
    });

    const ctxScholarship = document.getElementById('scholarshipChart').getContext('2d');
    scholarshipChart = new Chart(ctxScholarship,{
        type:'polarArea',
        data:{ labels:['Yes','No'], datasets:[{ data: initialData.scholarship, backgroundColor:['#27ae60','#c0392b'] }] },
        options:{plugins:{legend:{position:'bottom'}}}
    });
}

function updateCharts(data){
    document.getElementById('pendingCount').innerText = data.status[0];
    document.getElementById('acceptedCount').innerText = data.status[1];
    document.getElementById('rejectedCount').innerText = data.status[2];
    document.getElementById('programCount').innerText = data.program_labels.length;

    statusChart.data.datasets[0].data = data.status; statusChart.update();
    programChart.data.labels = data.program_labels; programChart.data.datasets[0].data = data.program_data; programChart.update();
    trendChart.data.labels = data.trend_labels; trendChart.data.datasets[0].data = data.trend_data; trendChart.update();
    scholarshipChart.data.datasets[0].data = data.scholarship; scholarshipChart.update();
}

async function fetchStats(){
    try{
        const res = await fetch('statistics_data.php');
        if(!res.ok) throw new Error('Network response was not ok');
        const json = await res.json();
        if(!statusChart) createCharts(json); else updateCharts(json);
    }catch(err){ console.error('Failed to fetch stats', err); }
}

document.getElementById('refreshBtn').addEventListener('click', function(){
    this.disabled = true; this.innerText = 'Refreshing...';
    fetchStats().finally(()=>{ this.disabled = false; this.innerHTML = '<i class="fa-solid fa-arrows-rotate"></i> Refresh'; });
});

// initialize
fetchStats();
</script>

</body>
</html>
