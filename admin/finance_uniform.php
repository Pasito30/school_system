<?php
require '../config.php';
require '../auth.php';

define('UNIFORM_FEE', 10000);

/* FILTERS */
$class_id = $_GET['class_id'] ?? '';
$term_id  = $_GET['term_id'] ?? '';

$where_students = "WHERE 1=1";
$where_payments = "WHERE payment_for='Uniform'";

if ($class_id !== '') {
    $where_students .= " AND s.class_id=".(int)$class_id;
}

if ($term_id !== '') {
    $where_payments .= " AND term_id=".(int)$term_id;
}

/* DATA */
$classes = $conn->query("SELECT * FROM classes ORDER BY class_name");
$terms   = $conn->query("SELECT * FROM terms ORDER BY id DESC");

$students = $conn->query("
SELECT s.id,s.full_name,c.class_name
FROM students s
LEFT JOIN classes c ON c.id=s.class_id
$where_students
ORDER BY c.class_name,s.full_name
") or die($conn->error);

$payments = [];
$q = $conn->query("
SELECT student_id,SUM(amount) total_paid
FROM finance_students
$where_payments
GROUP BY student_id
") or die($conn->error);

while($r=$q->fetch_assoc()){
    $payments[$r['student_id']] = $r['total_paid'];
}

/* CALCULATIONS */
$total_students=0;$total_paid=0;$total_expected=0;

$students->data_seek(0);
while($s=$students->fetch_assoc()){
    $total_students++;
    $total_expected+=UNIFORM_FEE;
    $total_paid+= $payments[$s['id']] ?? 0;
}
$students->data_seek(0);
?>

<!DOCTYPE html>
<html>
<head>
<title>Uniform Report</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>

/* ===== BACKGROUND ===== */
body{
    font-family:'Poppins',sans-serif;
    margin:0;
    color:#fff;
    background:linear-gradient(135deg,#000000,#ff2e93);
}

/* ===== ANIMATIONS ===== */
@keyframes fadeUp{
    from{opacity:0;transform:translateY(20px);}
    to{opacity:1;transform:translateY(0);}
}

/* ===== HEADER ===== */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 25px;
    background:rgba(0,0,0,0.6);
    backdrop-filter:blur(10px);
    animation:fadeUp .6s ease;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo img{height:45px;}

.btn{
    padding:8px 15px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
}

.btn-print{background:#22c55e;color:#fff}
.btn-back{background:#facc15;color:#000}

/* ===== CARD ===== */
.card{
    background:#ffffff;
    color:#000;
    margin:20px;
    padding:20px;
    border-radius:12px;
    animation:fadeUp .8s ease;
    box-shadow:0 10px 25px rgba(0,0,0,.3);
}

/* ===== FILTER ===== */
.filter{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}
.filter select{
    padding:8px;
}

/* ===== STATS ===== */
.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:10px;
    margin-bottom:15px;
}

.stat{
    background:#f1f5f9;
    padding:15px;
    border-radius:8px;
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#111;
    color:#fff;
    padding:10px;
    text-align:left;
}

td{
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:left;
}

tr:hover{
    background:#f9fafb;
}

/* ===== BADGES ===== */
.badge{
    padding:4px 10px;
    border-radius:5px;
    font-size:12px;
    font-weight:bold;
}

.paid{
    background:#dcfce7;
    color:#166534;
}

.outstanding{
    background:#fee2e2;
    color:#b91c1c;
}

/* ===== PRINT (VERY CLEAR) ===== */
@media print{

    body{
        background:#fff !important;
        color:#000 !important;
        font-size:12px;
    }

    .header,.filter,.btn{
        display:none !important;
    }

    .card{
        box-shadow:none;
        margin:0;
        padding:0;
    }

    .print-header{
        text-align:center;
        margin-bottom:10px;
    }

    .print-header img{
        height:80px;
    }

    .print-header h1{
        margin:5px 0;
        font-size:18px;
    }

    table{
        border-collapse:collapse;
        font-size:11px;
    }

    th,td{
        border:1px solid #000;
        padding:6px;
    }

    th{
        background:#ddd !important;
        color:#000 !important;
    }

    /* IMPORTANT: RED ARREARS */
    .outstanding{
        color:#d00000 !important;
        border:1px solid #d00000;
        background:none !important;
    }

    .paid{
        color:#000 !important;
        border:1px solid #000;
        background:none !important;
    }
}

</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="logo">
        <img src="../assets/logo.png">
        <h3>LIGHT OF RUBAVU</h3>
    </div>

    <div>
        <a href="report_finance.php" class="btn btn-back">Back</a>
        <button onclick="window.print()" class="btn btn-print">Print</button>
    </div>
</div>

<!-- FILTER -->
<div class="card">
<form method="GET" class="filter">

<select name="class_id">
<option value="">All Classes</option>
<?php while($c=$classes->fetch_assoc()): ?>
<option value="<?= $c['id'] ?>"><?= $c['class_name'] ?></option>
<?php endwhile; ?>
</select>

<select name="term_id">
<option value="">All Terms</option>
<?php while($t=$terms->fetch_assoc()): ?>
<option value="<?= $t['id'] ?>"><?= $t['term_name'] ?></option>
<?php endwhile; ?>
</select>

<button class="btn btn-print">Filter</button>

</form>
</div>

<!-- REPORT -->
<div class="card">

<!-- PRINT HEADER -->
<div class="print-header">
    <img src="../assets/logo.png"><br>
    <h1>LIGHT OF RUBAVU</h1>
    <p>Uniform Payment Report</p>
    <p>Date: <?= date("d M Y") ?></p>
</div>

<!-- STATS -->
<div class="stats">
<div class="stat"><strong><?= $total_students ?></strong><br>Total Students</div>
<div class="stat"><strong><?= number_format($total_paid) ?></strong><br>Total Paid</div>
<div class="stat"><strong><?= number_format($total_expected - $total_paid) ?></strong><br>Outstanding</div>
</div>

<!-- TABLE -->
<table>
<tr>
<th>#</th>
<th>Student Name</th>
<th>Class</th>
<th>Total Fee</th>
<th>Paid</th>
<th>Balance</th>
<th>Status</th>
</tr>

<?php $i=1; while($s=$students->fetch_assoc()):
$paid=$payments[$s['id']] ?? 0;
$balance=UNIFORM_FEE-$paid;
?>

<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($s['full_name']) ?></td>
<td><?= htmlspecialchars($s['class_name']) ?></td>
<td><?= number_format(UNIFORM_FEE) ?></td>
<td><?= number_format($paid) ?></td>
<td><?= number_format(max($balance,0)) ?></td>
<td>
<?= $balance<=0 
? "<span class='badge paid'>PAID</span>"
: "<span class='badge outstanding'>ARREARS</span>" ?>
</td>
</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>