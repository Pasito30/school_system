<?php include '../header.php'; ?>

<div class="card">
<h2>💵 Finance Reports</h2>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px">

<a class="btn" href="daily_payments.php">📆 Daily Payments</a>
<a class="btn" href="payments_by_purpose.php">📌 Payments by Purpose</a>
<a class="btn" href="student_financial_report.php">📊 Student Financial Report</a>
<a class="btn" href="monthly_outstanding.php">🗓️ Monthly Outstanding</a>

</div>
</div>

<style>
    
.btn{
    background:#0d6efd;
    color:#fff;
    padding:20px;
    text-align:center;
    border-radius:12px;
    text-decoration:none;
    font-weight:600;
}
.btn:hover{background:#0b5ed7}
</style>
