<?php
require '../config.php';
require '../auth.php';

define('GAMES_FEE',12000);

/* AUTO REFRESH */
header("Refresh:30");

/* FILTER */
$class_id = $_GET['class_id'] ?? '';

$where = "WHERE s.status='active'";
if($class_id!=''){
    $class_id = (int)$class_id;
    $where .= " AND s.class_id=$class_id";
}

/* FETCH CLASSES */
$classes = $conn->query("SELECT id,class_name FROM classes ORDER BY class_name");

/* FETCH STUDENTS */
$students = $conn->query("
SELECT s.id,s.full_name,c.class_name
FROM students s
LEFT JOIN classes c ON c.id=s.class_id
$where
ORDER BY c.class_name,s.full_name
");

/* PAYMENTS */
$payments = [];
$q = $conn->query("
SELECT student_id, SUM(amount) total_paid
FROM finance_students
WHERE payment_for='Games'
GROUP BY student_id
");

while($r=$q->fetch_assoc()){
    $payments[$r['student_id']] = $r['total_paid'];
}

/* STATS */
$total_students=0;
$total_paid=0;
$total_expected=0;

$students->data_seek(0);
while($s=$students->fetch_assoc()){
    $total_students++;
    $total_expected += GAMES_FEE;
    $total_paid += $payments[$s['id']] ?? 0;
}
$students->data_seek(0);
?>

<!DOCTYPE html>
<html>
<head>
<title>Games Finance Report</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

/* GLOBAL */
body{
font-family:'Poppins',sans-serif;
margin:0;
background:linear-gradient(135deg,#000000,#ff4da6);
color:#fff;
}

/* HEADER */
.header{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 40px;
background:rgba(0,0,0,0.7);
}

.header h2{
margin:0;
}

/* BUTTONS */
.btn{
padding:10px 18px;
border:none;
border-radius:30px;
font-weight:600;
cursor:pointer;
text-decoration:none;
margin-left:10px;
}

.btn-back{background:#ffc107;color:#000}
.btn-print{background:#0d6efd;color:#fff}

/* CARD */
.card{
margin:30px;
padding:25px;
border-radius:12px;
background:rgba(255,255,255,0.08);
}

/* FILTER */
select{
padding:8px;
border-radius:8px;
border:none;
}

/* REPORT HEADER */
.report-header{
display:flex;
align-items:center;
gap:20px;
border-bottom:2px solid #fff;
padding-bottom:15px;
margin-bottom:25px;
}

.report-header img{
height:80px;
}

.school-name{
font-size:24px;
font-weight:700;
}

.report-title{
font-size:18px;
font-weight:600;
color:#ddd;
}

/* STATS */
.stats{
display:flex;
gap:40px;
margin-bottom:20px;
flex-wrap:wrap;
}

.stat{
text-align:left;
}

.stat h3{
margin:0;
color:#ffccff;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th,td{
padding:10px;
text-align:left;
}

th{
background:#ff4da6;
color:#fff;
}

/* ROW COLORS */
.paid-row{
background:rgba(40,167,69,0.2);
}

.outstanding-row{
background:rgba(220,53,69,0.2);
}

/* CLASS ROW */
.class-row{
background:#000;
font-weight:bold;
}

/* BADGES */
.badge{
padding:5px 12px;
border-radius:20px;
font-size:12px;
}

.paid{background:#28a745}
.outstanding{background:#dc3545}

/* PRINT */
@media print{

body{
background:#fff;
color:#000;
}

.header,.no-print{
display:none;
}

.card{
box-shadow:none;
background:#fff;
margin:0;
}

/* STRONG COLORS FOR PRINT */
.paid-row{
background:#c6efce !important;
}

.outstanding-row{
background:#ffc7ce !important;
}

th{
background:#000;
color:#fff;
}

}

</style>
</head>

<body>

<div class="header no-print">
<h2>🎮 Games Finance Report</h2>
<div>
<a href="report_finance.php" class="btn btn-back">Back</a>
<button onclick="window.print()" class="btn btn-print">Print</button>
</div>
</div>

<div class="card no-print">
<form method="GET">
<select name="class_id">
<option value="">All Classes</option>
<?php while($c=$classes->fetch_assoc()): ?>
<option value="<?= $c['id'] ?>" <?= $class_id==$c['id']?'selected':'' ?>>
<?= htmlspecialchars($c['class_name']) ?>
</option>
<?php endwhile; ?>
</select>
<button class="btn btn-print">Apply</button>
</form>
</div>

<div class="card" id="print-area">

<!-- HEADER -->
<div class="report-header">
<img src="../assets/logo.png">
<div>
<div class="school-name">LIGHT OF RUBAVU</div>
<div class="report-title">Games Kits Finance Report</div>
</div>
</div>

<!-- STATS -->
<div class="stats">

<div class="stat">
<h3><?= $total_students ?></h3>
<p>Total Students</p>
</div>

<div class="stat">
<h3><?= number_format($total_paid) ?> FRW</h3>
<p>Total Collected</p>
</div>

<div class="stat">
<h3><?= number_format(max($total_expected-$total_paid,0)) ?> FRW</h3>
<p>Outstanding</p>
</div>

</div>

<!-- TABLE -->
<table>

<tr>
<th>#</th>
<th>Student Name</th>
<th>Class</th>
<th>Total</th>
<th>Paid</th>
<th>Balance</th>
<th>Status</th>
</tr>

<?php
$i=1;
$current_class='';

while($s=$students->fetch_assoc()):

if($current_class!=$s['class_name']){
$current_class=$s['class_name'];
echo "<tr class='class-row'><td colspan='7'>Class: ".$current_class."</td></tr>";
}

$paid=$payments[$s['id']]??0;
$balance=GAMES_FEE-$paid;

$row_class = ($balance<=0) ? 'paid-row' : 'outstanding-row';
?>

<tr class="<?= $row_class ?>">

<td><?= $i++ ?></td>
<td><?= htmlspecialchars($s['full_name']) ?></td>
<td><?= htmlspecialchars($s['class_name']) ?></td>
<td><?= number_format(GAMES_FEE) ?></td>
<td><?= number_format($paid) ?></td>
<td><?= number_format(max($balance,0)) ?></td>
<td>
<?= $balance<=0
? '<span class="badge paid">Paid</span>'
: '<span class="badge outstanding">Outstanding</span>' ?>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>