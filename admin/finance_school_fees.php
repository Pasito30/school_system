<?php
require '../config.php';
require '../auth.php';

/* ================= SETTINGS ================= */
define('TERM_FEE',40000);
define('TOTAL_TERMS',3);
define('TOTAL_FEE', TERM_FEE); // Total per student
header("Refresh: 60"); // auto-refresh every 60 seconds

/* ================= FILTERS ================= */
$year = $_GET['year'] ?? date('Y');
$term = $_GET['term'] ?? 'all';
$class_id = $_GET['class_id'] ?? 'all';
$search = $_GET['search'] ?? '';

$where = "WHERE s.status='active' AND YEAR(f.payment_date) = $year";

if(in_array($term,['1','2','3'])){
    $where .= " AND f.term = $term";
}
if($class_id != 'all'){
    $class_id = (int)$class_id;
    $where .= " AND s.class_id = $class_id";
}
if($search != ''){
    $where .= " AND s.full_name LIKE '%".$conn->real_escape_string($search)."%'";
}

/* ================= FETCH CLASSES ================= */
$classes = $conn->query("SELECT id,class_name FROM classes ORDER BY class_name");

/* ================= FETCH STUDENTS ================= */
$students=$conn->query("
SELECT s.id, s.full_name, c.class_name, c.id class_id
FROM students s
LEFT JOIN classes c ON c.id=s.class_id
WHERE s.status='active'
ORDER BY c.class_name,s.full_name
");

/* ================= FETCH PAYMENTS ================= */
$payments=[];
$q=$conn->query("
SELECT student_id, SUM(amount) total_paid
FROM finance_students f
JOIN students s ON s.id=f.student_id
WHERE f.payment_for='School Fees' AND s.status='active'
GROUP BY student_id
");
while($r=$q->fetch_assoc()){
    $payments[$r['student_id']]=$r['total_paid'];
}

/* ================= CHART DATA ================= */
$chart=$conn->query("
SELECT c.class_name, SUM(f.amount) total
FROM finance_students f
JOIN students s ON s.id=f.student_id
JOIN classes c ON c.id=s.class_id
WHERE f.payment_for='School Fees' AND s.status='active'
GROUP BY c.class_name
ORDER BY c.class_name
");

$labels=[]; $data=[];
while($row=$chart->fetch_assoc()){
    $labels[]=$row['class_name'];
    $data[]=$row['total'];
}

/* ================= OUTSTANDING ================= */
$outstanding=$conn->query("
SELECT s.full_name, c.class_name, COALESCE(SUM(f.amount),0) paid
FROM students s
LEFT JOIN classes c ON c.id=s.class_id
LEFT JOIN finance_students f
    ON f.student_id=s.id AND f.payment_for='School Fees'
WHERE s.status='active'
GROUP BY s.id
HAVING paid < ".TOTAL_FEE."
");

/* ================= STATS ================= */
$total_students=0; $total_paid=0; $total_expected=0;
?>

<!DOCTYPE html>
<html>
<head>
<title>💰 School Finance Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    font-family:'Poppins',sans-serif;
    margin:0;
    background:linear-gradient(135deg,#000000,#ff2f92);
    color:#fff;
}

/* HEADER */
.header{
    background:#000;
    padding:20px 35px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.header h2{margin:0; letter-spacing:3px; font-size:22px;}

.btn{padding:10px 18px; border:none; border-radius:30px; font-weight:600; cursor:pointer; text-decoration:none; margin-left:5px;}
.btn-back{background:#fff;color:#000;}
.btn-print{background:#ff2f92;color:#fff;}
.btn-export{background:#00ffcc;color:#000;}

/* CARD */
.card{
    background:#fff;
    color:#000;
    margin:30px;
    padding:30px;
    border-radius:16px;
    box-shadow:0 15px 35px rgba(0,0,0,.2);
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
.report-header img{height:90px;}
.report-title{font-size:28px;
                font-weight:700;
                letter-spacing:4px;}
.report-sub{color:#555;
font-weight:600;}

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
.stat h3{margin:0;font-size:26px;color:#ff2f92;}
.stat p{margin:6px 0 0;font-weight:600;}

/* TABLE (UPDATED ALIGNMENT) */
table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th{
padding:12px;
border-bottom:1px solid #ddd;
text-align:left;
background:#000;
color:#fff;
font-size:13px;
}

td{
padding:12px;
border-bottom:1px solid #ddd;
text-align:left;
}

/* Right align numeric columns */
td:nth-child(1),
td:nth-child(4),
td:nth-child(5),
td:nth-child(6){
text-align:right;
}

tr:nth-child(even){background:#f8f9fa;}

.class-row{
background:#ffe3f1;
font-weight:700;
text-align:left;
}

.badge{
padding:6px 14px;
border-radius:20px;
font-size:12px;
font-weight:600;
}

.paid{background:#d4edda;color:#155724;}
.outstanding{background:#f8d7da;color:#721c24;}

.chart-box{margin-top:40px;}

.filters{margin-bottom:20px;}
.filters select,input{
padding:8px 12px;
margin-right:10px;
border-radius:6px;
border:1px solid #ccc;
}
.filters button{
padding:8px 16px;
border-radius:6px;
border:none;
background:#ff2f92;
color:#fff;
cursor:pointer;
}

@media print{
body *{visibility:hidden}
#print-area,#print-area *{visibility:visible;print-color-adjust:exact;-webkit-print-color-adjust:exact;}
#print-area{position:absolute;top:0;left:0;width:100%;}
.no-print{display:none}
}
</style>
</head>

<body>

<div class="header no-print">
<h2>💰 School Finance Dashboard</h2>
<div>
<a href="report_finance.php" class="btn btn-back">⬅ Back</a>
<button onclick="window.print()" class="btn btn-print">🖨️ Print</button>
<a href="export_school_excel.php" class="btn btn-export">📊 Export Excel</a>
</div>
</div>

<div class="card">

<!-- FILTERS -->
<form method="GET" class="filters no-print">
<select name="year">
<?php for($y=date('Y');$y>=2020;$y--): ?>
<option value="<?= $y ?>" <?= $year==$y?'selected':'' ?>><?= $y ?></option>
<?php endfor; ?>
</select>

<select name="term">
<option value="all" <?= $term=='all'?'selected':'' ?>>All Terms</option>
<option value="1" <?= $term==1?'selected':'' ?>>Term 1</option>
<option value="2" <?= $term==2?'selected':'' ?>>Term 2</option>
<option value="3" <?= $term==3?'selected':'' ?>>Term 3</option>
</select>

<select name="class_id">
<option value="all">All Classes</option>
<?php while($c=$classes->fetch_assoc()): ?>
<option value="<?= $c['id'] ?>" <?= $class_id==$c['id']?'selected':'' ?>>
<?= $c['class_name'] ?>
</option>
<?php endwhile; ?>
</select>

<input type="text" name="search" placeholder="Search Student" value="<?= htmlspecialchars($search) ?>">
<button type="submit">Apply Filters</button>
</form>

</div>

<div class="card" id="print-area">

<div class="report-header">
<img src="../assets/logo.png">
<div>
<div class="report-title">LIGHT OF RUBAVU</div>
<div class="report-sub">
School Fees Finance Report - <?= htmlspecialchars($year) ?>
<?= $term=='all'?'All Terms':'Term '.$term ?>
</div>
</div>
</div>

<!-- STATS -->
<div class="stats">
<?php
$students->data_seek(0);
$total_students=0; $total_paid=0; $total_expected=0;

while($s=$students->fetch_assoc()){
    $total_students++;
    $total_expected+=TOTAL_FEE;
    $total_paid+=$payments[$s['id']]??0;
}
$students->data_seek(0);
?>

<div class="stat"><h3><?= $total_students ?></h3><p>Total Active Students</p></div>
<div class="stat"><h3><?= number_format($total_expected) ?> FRW</h3><p>Total Fees Expected</p></div>
<div class="stat"><h3><?= number_format($total_paid) ?> FRW</h3><p>Total Collected</p></div>
<div class="stat"><h3><?= number_format(max($total_expected-$total_paid,0)) ?> FRW</h3><p>Total Outstanding</p></div>
</div>

<!-- TABLE -->
<table>
<tr>
<th>#</th>
<th>Student</th>
<th>Class</th>
<th>Total Fee</th>
<th>Paid</th>
<th>Balance</th>
<th>Status</th>
</tr>

<?php
$i=1; $current_class='';
while($s=$students->fetch_assoc()):
if($current_class!=$s['class_name']){
$current_class=$s['class_name'];
echo "<tr class='class-row'><td colspan='7'>Class: ".htmlspecialchars($current_class)."</td></tr>";
}
$paid=$payments[$s['id']]??0;
$balance=TOTAL_FEE-$paid;
?>

<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($s['full_name']) ?></td>
<td><?= htmlspecialchars($s['class_name']) ?></td>
<td><?= number_format(TOTAL_FEE) ?></td>
<td><?= number_format($paid) ?></td>
<td><?= number_format(max($balance,0)) ?></td>
<td><?= $balance<=0? '<span class="badge paid">Paid</span>' : '<span class="badge outstanding">Outstanding</span>' ?></td>
</tr>

<?php endwhile; ?>
</table>

</div>

</body>
</html>