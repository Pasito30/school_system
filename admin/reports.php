<?php
require '../config.php';
require '../auth.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Reports Dashboard</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

body{
    font-family:Poppins,Arial;
    margin:0;
    min-height:100vh;
    color:#111;

    /* Professional low-bright background */
    background:
        linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
        url('https://images.unsplash.com/photo-1554224154-22dec7ec8818?auto=format&fit=crop&w=1920&q=80')
        no-repeat center center fixed;
    background-size:cover;
}

/* Exit button */
.exit {
    position: fixed;
    top: 20px;
    right: 25px;
    background: #ffc107;
    padding: 10px 24px;
    border-radius: 30px;
    color: #000;
    text-decoration: none;
    font-weight: 600;
    transition: background 0.3s, transform 0.2s;
    z-index: 10;
}
.exit:hover {
    background: #e0a800;
    transform: scale(1.05);
}

/* Main wrapper */
.wrapper{
    max-width:1200px;
    margin:80px auto;
    padding:30px;
}

/* Page title */
h2{
    color:#fff;
    margin-bottom:30px;
    text-align:center;
    font-size:30px;
}

/* Grid */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:30px;
}

/* Cards */
.card{
    background:rgba(255,255,255,0.95);
    padding:30px;
    border-radius:20px;
    box-shadow:0 18px 40px rgba(0,0,0,.25);
    transition:transform .25s, box-shadow .25s;
}
.card:hover{
    transform:translateY(-6px);
    box-shadow:0 22px 45px rgba(0,0,0,.35);
}

.card h3{
    margin-top:0;
    font-size:20px;
}
.card p{
    color:#555;
    margin-bottom:18px;
}

/* Buttons */
.btn{
    display:block;
    margin-top:15px;
    padding:14px;
    text-align:center;
    background:#0d6efd;
    color:white;
    border-radius:12px;
    text-decoration:none;
    font-weight:600;
    transition:background .3s;
}
.btn:hover{
    background:#0b5ed7;
}
</style>
</head>

<body>

<a href="dashboard.php" class="exit">Exit</a>

<div class="wrapper">
    <h2>📊 Reports Dashboard</h2>

    <div class="grid">

        <div class="card">
            <h3>👨‍🎓 Student Reports</h3>
            <p>Student lists, class & gender filters</p>
            <a class="btn" href="report_students.php">Open</a>
        </div>

        <div class="card">
            <h3>💵 Finance Reports</h3>
            <p>Fees, uniform, games & outstanding balances</p>
            <a class="btn" href="report_finance.php">Open</a>
        </div>

    </div>
</div>

</body>
</html>
