<?php
require '../config.php';
require '../auth.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Finance Reports</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

*{
    box-sizing:border-box;
}

/* ===== PAGE BACKGROUND ===== */
body {
    font-family: 'Poppins', Arial, sans-serif;
    margin: 0;
    min-height: 100vh;
    color: #fff;

    /* Low-brightness finance background */
    background:
        linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
        url('https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=1920&q=80')
        no-repeat center center fixed;

    background-size: cover;
}

/* ===== MAIN WRAPPER ===== */
.wrapper {
    max-width: 1100px;
    margin: 0 auto;
    padding: 40px 20px 60px;
}

/* ===== TOP ACTIONS ===== */
.top-actions{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;
    margin-bottom:30px;
}

/* ===== PAGE TITLE ===== */
h2{
    text-align:center;
    font-size:32px;
    margin:20px 0 35px;
    letter-spacing:2px;
}

/* ===== GRID ===== */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 26px;
}

/* ===== CARDS ===== */
.card {
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);

    padding: 28px 25px;
    border-radius: 20px;

    box-shadow: 0 14px 35px rgba(0, 0, 0, 0.35);
    text-align: center;

    transition: transform .25s ease, box-shadow .25s ease;
}

.card:hover{
    transform: translateY(-6px);
    box-shadow: 0 20px 45px rgba(0,0,0,.45);
}

.card h3 {
    margin-top: 0;
    margin-bottom: 12px;
    font-size:20px;
}

.card p {
    color: #e0e0e0;
    font-size:14px;
}

/* ===== BUTTONS ===== */
.btn {
    display: inline-block;
    margin-top: 18px;
    padding: 14px 22px;
    background: #198754;
    color: white;
    border-radius: 14px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.btn:hover {
    background: #157347;
}

/* ===== EXIT / BACK ===== */
.exit {
    padding: 10px 22px;
    background: #dc3545;
    color: white;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.exit:hover {
    background: #b02a37;
}

/* ===== RESPONSIVE ===== */
@media(max-width:768px){
    h2{
        font-size:24px;
    }
    .top-actions{
        justify-content:center;
    }
}
</style>
</head>

<body>

<div class="wrapper">

    <!-- TOP ACTIONS -->
    <div class="top-actions">
        <a class="btn" href="reset_term.php">🔁 End Term</a>
        <a class="exit" href="reports.php">⬅ Back to Reports</a>
    </div>

    <h2>💵 Finance Reports</h2>

    <div class="grid">

        <div class="card">
            <h3>🧮 School Fees (Per Term)</h3>
            <p>Balances per student for the current term</p>
            <a class="btn" href="finance_school_fees.php">View Report</a>
        </div>

        <div class="card">
            <h3>👕 Uniform Fee</h3>
            <p>Uniform payments & outstanding</p>
            <a class="btn" href="finance_uniform.php">View Report</a>
        </div>

        <div class="card">
            <h3>🎽 Games Kits Fee</h3>
            <p>Games kits payments & balances</p>
            <a class="btn" href="finance_games.php">View Report</a>
        </div>

        <div class="card">
            <h3>📅 Monthly Outstanding</h3>
            <p>Outstanding amounts per month</p>
            <a class="btn" href="finance_monthly_outstanding.php">View Report</a>
        </div>

    </div>
</div>

</body>
</html>
