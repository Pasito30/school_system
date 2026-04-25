<?php
require '../config.php';
require '../auth.php';

/* SETTINGS */
define('TERM_FEE',35000);
define('MONTHLY_FEE',TERM_FEE/3);

/* FILTER TERM */
$term=$_GET['term'] ?? 'all';

$termMonths=[
1=>[1,2,3],
2=>[4,5,6],
3=>[7,8,9]
];

/* FETCH STUDENTS (ACTIVE ONLY) */
$students=$conn->query("
SELECT s.id,s.full_name,c.class_name,c.id class_id
FROM students s
LEFT JOIN classes c ON c.id=s.class_id
WHERE s.status='active'
ORDER BY c.class_name,s.full_name
");

/* FETCH PAYMENTS */
$payments=[];

$q=$conn->query("
SELECT student_id,MONTH(payment_date) month_no,SUM(amount) total_paid
FROM finance_students
WHERE payment_for='School Fees'
GROUP BY student_id,MONTH(payment_date)
");

while($r=$q->fetch_assoc()){
$payments[$r['student_id']][$r['month_no']]=$r['total_paid'];
}

/* CHART DATA */
$chart=$conn->query("
SELECT MONTH(payment_date) m,SUM(amount) total
FROM finance_students
WHERE payment_for='School Fees'
GROUP BY MONTH(payment_date)
ORDER BY m
");

$labels=[];
$data=[];

while($row=$chart->fetch_assoc()){
$labels[]=date('F',mktime(0,0,0,$row['m'],1));
$data[]=$row['total'];
}

/* STATS */
$total_students=0;
$total_paid=0;
$total_expected=0;
?>

<!DOCTYPE html>
<html>
<head>

<title>Monthly Outstanding Finance Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
font-family:'Poppins',sans-serif;
margin:0;
background:linear-gradient(135deg,#000,#ff2f92);
color:#fff;
}

/* HEADER */

.header{
padding:22px 35px;
display:flex;
justify-content:space-between;
align-items:center;
background:linear-gradient(90deg,#000,#ff2f92);
}

.header h2{
margin:0;
letter-spacing:3px;
}

/* BUTTONS */

.btn{
padding:10px 18px;
border:none;
border-radius:30px;
cursor:pointer;
font-weight:600;
text-decoration:none;
}

.btn-back{background:#fff;color:#000;}
.btn-print{background:#ff2f92;color:#fff;}
.btn-export{background:#198754;color:#fff;}
.btn-receipt{background:#0d6efd;color:#fff;font-size:12px;padding:6px 12px}

/* CARD */

.card{
background:#fff;
color:#000;
margin:30px;
padding:30px;
border-radius:16px;
box-shadow:0 15px 35px rgba(0,0,0,.25);
}

/* REPORT HEADER */

.report-header{
display:flex;
align-items:center;
gap:20px;
border-bottom:3px solid #ff2f92;
padding-bottom:15px;
margin-bottom:25px;
}

.report-header img{
height:90px;
}

.report-title{
font-size:28px;
font-weight:700;
letter-spacing:4px;
}

/* STATS */

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-bottom:25px;
}

.stat{
background:#f8f9fa;
padding:20px;
border-radius:10px;
text-align:center;
}

.stat h3{
margin:0;
font-size:26px;
color:#ff2f92;
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:12px;
border-bottom:1px solid #ddd;
text-align:center;
}

th{
background:#000;
color:#fff;
font-size:13px;
}

tr:nth-child(even){
background:#f8f9fa;
}

/* CLASS HEADER */

.class-row{
background:#ffe3f1;
font-weight:700;
text-align:left;
}

/* BADGES */

.badge{
padding:6px 14px;
border-radius:20px;
font-size:12px;
font-weight:600;
}

.paid{background:#d4edda;color:#155724;}
.outstanding{background:#f8d7da;color:#721c24;}

/* CHART */

.chart-box{
margin-top:40px;
}

/* FILTER */

.filter{
margin-bottom:20px;
}

select{
padding:8px;
border-radius:6px;
}

/* PRINT */

@media print{

body *{visibility:hidden}

#print-area,
#print-area *{visibility:visible}

#print-area{
position:absolute;
top:0;
left:0;
width:100%;
}

.no-print{display:none}

}

</style>

</head>

<body>

<div class="header no-print">

<h2>📅 Monthly Finance Dashboard</h2>

<div>

<a href="report_finance.php" class="btn btn-back">⬅ Back</a>

<a href="export_monthly_excel.php" class="btn btn-export">Excel</a>

<button onclick="window.print()" class="btn btn-print">Print / PDF</button>

</div>

</div>

<div class="card no-print">

<form method="GET" class="filter">

<select name="term">

<option value="all">All Terms</option>
<option value="1">Term 1</option>
<option value="2">Term 2</option>
<option value="3">Term 3</option>

</select>

<button class="btn btn-print">Apply Filter</button>

</form>

</div>

<div class="card" id="print-area">

<div class="report-header">

<img src="../assets/logo.png">

<div>

<div class="report-title">LIGHT OF RUBAVU</div>

<div>Monthly Outstanding Finance Report</div>

</div>

</div>

<div class="stats">

<?php

$students->data_seek(0);

while($s=$students->fetch_assoc()){

$total_students++;

for($m=1;$m<=9;$m++){

$total_expected+=MONTHLY_FEE;
$total_paid+=$payments[$s['id']][$m] ?? 0;

}

}

$students->data_seek(0);

?>

<div class="stat">
<h3><?= $total_students ?></h3>
<p>Total Active Students</p>
</div>

<div class="stat">
<h3><?= number_format($total_paid) ?></h3>
<p>Total Collected</p>
</div>

<div class="stat">
<h3><?= number_format(max($total_expected-$total_paid,0)) ?></h3>
<p>Total Outstanding</p>
</div>

</div>

<table>

<tr>
<th>#</th>
<th>Student</th>
<th>Class</th>
<th>Month</th>
<th>Expected</th>
<th>Paid</th>
<th>Balance</th>
<th>Status</th>
<th>Receipt</th>
</tr>

<?php

$i=1;
$current_class='';

while($s=$students->fetch_assoc()):

if($current_class!=$s['class_name']){

$current_class=$s['class_name'];

echo "<tr class='class-row'>
<td colspan='9'>Class: ".htmlspecialchars($current_class)."</td>
</tr>";

}

for($m=1;$m<=3;$m++):

$paid=$payments[$s['id']][$m] ?? 0;

$balance=MONTHLY_FEE-$paid;

?>

<tr>

<td><?= $i++ ?></td>

<td><?= htmlspecialchars($s['full_name']) ?></td>

<td><?= htmlspecialchars($s['class_name']) ?></td>

<td><?= date('F',mktime(0,0,0,$m,1)) ?></td>

<td><?= number_format(MONTHLY_FEE) ?></td>

<td><?= number_format($paid) ?></td>

<td><?= number_format(max($balance,0)) ?></td>

<td>

<?= $balance<=0
? '<span class="badge paid">Paid</span>'
: '<span class="badge outstanding">Outstanding</span>' ?>

</td>

<td>

<a href="../receipts/payment_receipt.php?student_id=<?= $s['id'] ?>" class="btn-receipt">

Receipt

</a>

</td>

</tr>

<?php endfor; endwhile; ?>

</table>

<div class="chart-box">

<h3>Monthly School Fees Collection</h3>

<canvas id="financeChart"></canvas>

</div>

</div>

<script>

const ctx=document.getElementById('financeChart');

new Chart(ctx,{
type:'line',
data:{
labels:<?= json_encode($labels) ?>,
datasets:[{
label:'Fees Collected',
data:<?= json_encode($data) ?>
}]
}
});

</script>

</body>
</html>