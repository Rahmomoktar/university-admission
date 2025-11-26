<?php
// Landing page for University Admission system
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>University Admission Portal</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root{--primary:#3c3384;--accent:#e67e22;--muted:#6b6b6b}
        body{margin:0;font-family:Arial,Helvetica,sans-serif;color:#222;background:linear-gradient(180deg,#f7f9fc,#eef3ff)}
        .hero{max-width:1100px;margin:48px auto;padding:48px;background:#fff;border-radius:14px;box-shadow:0 10px 40px rgba(50,50,93,0.08);display:flex;gap:32px;align-items:center}
        .hero-left{flex:1}
        .logo{font-weight:800;color:var(--primary);font-size:1.1rem}
        h1{margin:8px 0 12px;font-size:2.1rem;color:var(--primary)}
        p.lead{color:var(--muted);font-size:1.05rem;margin-bottom:20px}
        .cta{display:flex;gap:12px;flex-wrap:wrap}
        .btn{display:inline-flex;align-items:center;gap:10px;padding:12px 18px;border-radius:10px;border:0;cursor:pointer;font-weight:700}
        .btn-primary{background:linear-gradient(90deg,var(--accent),var(--primary));color:#fff}
        .btn-alt{background:#fff;border:1px solid #e6e6e6;color:var(--primary)}
        .btn-ghost{background:transparent;color:var(--primary)}
        .features{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:28px}
        .feature{background:#fbfbff;padding:14px;border-radius:10px;border:1px solid #f0f0ff}
        .feature i{color:var(--accent);font-size:18px;margin-right:8px}
        .hero-right{width:360px}
        .card{background:linear-gradient(180deg,#fff,#faf8ff);padding:18px;border-radius:12px;box-shadow:0 6px 20px rgba(60,51,132,0.06)}
        .role{display:flex;flex-direction:column;gap:8px}
        .role a{display:block;padding:10px 12px;border-radius:8px;text-decoration:none;color:var(--primary);background:#fff;border:1px solid #eee;font-weight:600}
        .footer{max-width:1100px;margin:24px auto;text-align:center;color:#777;font-size:0.95rem}
        @media (max-width:880px){.hero{flex-direction:column}.hero-right{width:100%}}
    </style>
</head>
<body>

<div class="hero">
    <div class="hero-left">
        <div class="logo"><i class="fa-solid fa-graduation-cap"></i> University Admission</div>
        <h1>Make admission easy — for students and universities</h1>
        <p class="lead">A simple admission management system. Students search and apply, universities review applicants, and admins oversee the process — all from one place.</p>

        <div class="cta">
            <a class="btn btn-primary" href="register.php"><i class="fa-solid fa-user-plus"></i> Register</a>
            <a class="btn btn-alt" href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
            <a class="btn btn-ghost" href="explore_universities.php"><i class="fa-solid fa-book"></i> Browse Programs</a>
        </div>

        <div class="features">
            <div class="feature"><strong><i class="fa-solid fa-file-signature"></i> Easy Applications</strong><div style="color:var(--muted);margin-top:6px">Students upload documents and apply in minutes.</div></div>
            <div class="feature"><strong><i class="fa-solid fa-user-check"></i> Manage Applicants</strong><div style="color:var(--muted);margin-top:6px">Universities review, accept or reject applications.</div></div>
            <div class="feature"><strong><i class="fa-solid fa-bolt"></i> Fast Setup</strong><div style="color:var(--muted);margin-top:6px">Admins can configure the system quickly and securely.</div></div>
        </div>
    </div>
    <div class="hero-right">
        <div class="card">
            <h3 style="margin:0 0 12px;color:var(--primary)">Get Started</h3>
            <div class="role">
                <a href="register.php?role=student"><i class="fa-solid fa-user-graduate"></i> I'm a Student — Register</a>
                <a href="register.php?role=university"><i class="fa-solid fa-building-columns"></i> I'm a University — Register</a>
                <div style="padding:10px 12px;border-radius:8px;background:#fff;border:1px solid #eee;color:#666;font-weight:600">Admin accounts are managed by the system administrator.</div>
                <a href="login.php" style="margin-top:6px;text-align:center;color:#666">Already have an account? Login</a>
            </div>
        </div>
        <div style="height:14px"></div>
        <div class="card" style="text-align:center;color:var(--muted);font-size:0.95rem">Want a demo or help configuring the system? Contact the administrator.</div>
    </div>
</div>

<div class="footer">&copy; <?= date('Y') ?> University Admission Portal — Built with care</div>

</body>
</html>