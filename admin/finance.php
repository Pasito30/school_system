<?php
include 'header.php';
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

body{
    background:
        linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
        url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1800&q=80')
        no-repeat center center fixed;
    background-size:cover;
    font-family:'Poppins',sans-serif;
}

/* MAIN CONTENT */
.content{
    padding:30px;
}

/* SCHOOL TITLE */
.school-title{
    text-align:center;
    font-size:38px;
    font-weight:700;
    letter-spacing:8px; /* STRETCHED */
    color:#ffffff;
    margin-bottom:30px;
}

/* HEADER */
.finance-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.finance-header h2{
    font-size:26px;
    color:#ffffff;
}

/* CARDS GRID */
.finance-cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
}

/* CARD */
.finance-card{
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(14px);
    -webkit-backdrop-filter:blur(14px);
    border-radius:14px;
    padding:30px;
    box-shadow:0 15px 35px rgba(0,0,0,.45);
    text-align:center;
    transition:0.3s;
    color:#fff;
}

.finance-card:hover{
    transform:translateY(-8px);
}

/* ICONS */
.finance-icon{
    font-size:60px;
    margin-bottom:18px;
}

.student-icon{ color:#0d6efd; }
.teacher-icon{ color:#28a745; }

/* CARD TEXT */
.finance-card h3{
    margin-bottom:12px;
    font-size:22px;
}

.finance-card p{
    color:#e0e0e0;
    font-size:15px;
    margin-bottom:22px;
    line-height:1.6;
}

/* BUTTONS */
.finance-card a{
    display:inline-block;
    padding:11px 20px;
    border-radius:8px;
    text-decoration:none;
    color:white;
    font-weight:600;
}

.btn-student{ background:#0d6efd; }
.btn-teacher{ background:#28a745; }

/* EXIT BUTTON */
.exit-btn{
    background:#dc3545;
    color:white;
    padding:10px 18px;
    border-radius:6px;
    text-decoration:none;
    font-weight:600;
}
.exit-btn:hover{
    background:#b02a37;
}
</style>

<div class="content">

<!-- SCHOOL TITLE -->
<div class="school-title">
    LIGHT OF RUBAVU
</div>

<div class="finance-header">
    <h2>💰 Finance Management</h2>
    <a href="dashboard.php" class="exit-btn">🚪 Exit</a>
</div>

<div class="finance-cards">

    <!-- STUDENT FEES -->
    <div class="finance-card">
        <div class="finance-icon student-icon">🎓</div>
        <h3>Student Fee Payments</h3>
        <p>
            Receive school fees, generate receipts,
            track payments, balances, and financial history
            for every student.
        </p>
        <a href="finance_students.php" class="btn-student">
            ➕ Manage Student Fees
        </a>
    </div>


</div>

</div>
</body>
</html>
