<?php
include 'header.php';

$TOTAL_FEES = 36000;

$student_id = (int)($_GET['student_id'] ?? 0);

/* ================= STUDENT INFO ================= */
$student = $conn->query("
    SELECT students.full_name, classes.class_name
    FROM students
    LEFT JOIN classes ON classes.id = students.class_id
    WHERE students.id = $student_id
")->fetch_assoc();

/* ================= PAYMENTS ================= */
$payments = $conn->query("
    SELECT amount, payment_date
    FROM finance_students
    WHERE student_id = $student_id
    ORDER BY payment_date
");

$total_paid = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Financial Report</title>

<style>
/* ================= GENERAL ================= */
body{
    font-family:'Segoe UI', Arial, sans-serif;
    margin:40px;
    background:#ffffff;
    color:#222;
}

/* ================= HEADER ================= */
.report-header{
    display:flex;
    align-items:center;
    gap:20px;
    border-bottom:4px solid #0d6efd;
    padding-bottom:15px;
}

.report-header img{
    width:90px;
    height:auto;
}

.school-info h2{
    margin:0;
    color:#0d6efd;
    letter-spacing:2px;
}

.school-info h4{
    margin:5px 0 0;
    color:#198754;
    font-weight:600;
}

/* ================= TITLE ================= */
.report-title{
    text-align:center;
    margin:25px 0;
}

.report-title h3{
    color:#b8860b; /* Golden */
    margin:0;
    text-transform:uppercase;
    letter-spacing:2px;
}

/* ================= BOX ================= */
.report-box{
    border:2px solid #198754;
    padding:20px;
    border-radius:10px;
}

/* ================= STUDENT INFO ================= */
.info-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px;
    margin-bottom:15px;
}

.info-grid p{
    margin:6px 0;
}

/* ================= TABLE ================= */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th,td{
    border:1px solid #198754;
    padding:10px;
    text-align:left;
}

th{
    background:#0d6efd;
    color:white;
    font-size:14px;
}

tbody tr:nth-child(even){
    background:#f9fdfb;
}

/* ================= SUMMARY ================= */
.summary{
    margin-top:15px;
    padding:15px;
    background:#f1f8f5;
    border-left:5px solid #b8860b;
    font-weight:bold;
}

/* ================= FOOTER ================= */
.footer{
    margin-top:25px;
    display:flex;
    justify-content:space-between;
    font-size:13px;
}

/* ================= PRINT SETTINGS ================= */
@media print{
    button, a, .btn{
        display:none !important;
    }

    body{
        margin:20px;
    }
}
</style>
</head>

<body onload="window.print()">

<!-- ================= HEADER WITH LOGO ================= -->
<div class="report-header">
    <!-- CHANGE LOGO PATH IF NEEDED -->
    <img src="logo.png" alt="School Logo">

    <div class="school-info">
        <h2>LIGHT OF RUBAVU SCHOOL</h2>
        <h4>Excellence • Discipline • Integrity</h4>
    </div>
</div>

<!-- ================= TITLE ================= -->
<div class="report-title">
    <h3>Student Financial Report</h3>
</div>

<!-- ================= REPORT CONTENT ================= -->
<div class="report-box">

    <div class="info-grid">
        <p><strong>Student Name:</strong> <?= htmlspecialchars($student['full_name']) ?></p>
        <p><strong>Class:</strong> <?= htmlspecialchars($student['class_name']) ?></p>
        <p><strong>Total Fees:</strong> <?= number_format($TOTAL_FEES) ?> FRW</p>
        <p><strong>Report Date:</strong> <?= date('d M Y') ?></p>
    </div>

    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Payment Date</th>
            <th>Amount (FRW)</th>
        </tr>
        </thead>
        <tbody>
        <?php $i=1; while($p = $payments->fetch_assoc()):
            $total_paid += $p['amount'];
        ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= date('d M Y', strtotime($p['payment_date'])) ?></td>
            <td><?= number_format($p['amount']) ?></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <div class="summary">
        <p>Total Paid: <?= number_format($total_paid) ?> FRW</p>
        <p>Outstanding Balance: <?= number_format(max($TOTAL_FEES - $total_paid,0)) ?> FRW</p>
    </div>

</div>

<!-- ================= FOOTER ================= -->
<div class="footer">
    <div>Prepared by: School Bursar</div>
    <div>Signature: ____________________</div>
</div>

</body>
</html>
