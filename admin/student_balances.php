<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'header.php';
include 'sidebar.php';

/* ================= FIXED FEES ================= */
$fee = 36000;
$fq = $conn->query("SELECT fixed_fee FROM school_fees LIMIT 1");
if ($fq && $fq->num_rows > 0) {
    $fee = $fq->fetch_assoc()['fixed_fee'];
}

/* ================= FETCH STUDENTS + PAYMENTS ================= */
$balances = $conn->query("
    SELECT 
        students.id,
        students.full_name,
        classes.class_name,
        IFNULL(SUM(finance_payments.amount_paid),0) AS total_paid
    FROM students
    LEFT JOIN classes ON classes.id = students.class_id
    LEFT JOIN finance_payments ON finance_payments.student_id = students.id
    GROUP BY students.id
    ORDER BY students.full_name
");
?>

<style>
body{
    background:#f4f6f8;
}
.box{
    background:white;
    padding:20px;
    border-radius:10px;
}
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:10px;
    border-bottom:1px solid #ddd;
}
th{
    background:#f1f1f1;
}
.paid{
    color:green;
    font-weight:bold;
}
.overdue{
    color:red;
    font-weight:bold;
}
.partial{
    color:orange;
    font-weight:bold;
}
</style>

<div class="content">

<h2>📊 Student Fee Balances</h2>

<div class="box">

<table>
<tr>
<th>Student</th>
<th>Class</th>
<th>Total Paid (FRW)</th>
<th>Fees (FRW)</th>
<th>Balance (FRW)</th>
<th>Status</th>
</tr>

<?php if ($balances): while ($b = $balances->fetch_assoc()): 

$balance = $fee - $b['total_paid'];

if ($balance <= 0) {
    $status = '<span class="paid">CLEARED</span>';
} elseif ($b['total_paid'] == 0) {
    $status = '<span class="overdue">OVERDUE</span>';
} else {
    $status = '<span class="partial">PARTIAL</span>';
}
?>

<tr>
<td><?= $b['full_name'] ?></td>
<td><?= $b['class_name'] ?></td>
<td><?= number_format($b['total_paid']) ?></td>
<td><?= number_format($fee) ?></td>
<td><?= number_format(max($balance,0)) ?></td>
<td><?= $status ?></td>
</tr>

<?php endwhile; endif; ?>

</table>

</div>

</div>

</body>
</html>
