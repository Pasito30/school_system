<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'header.php';

/* ================= FIXED SCHOOL FEES ================= */
$fixed_fee = 40000;
$q = $conn->query("SELECT fixed_fee FROM school_fees LIMIT 1");
if ($q && $q->num_rows > 0) {
    $fixed_fee = $q->fetch_assoc()['fixed_fee'];
}

/* ================= DELETE PAYMENT ================= */
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM finance_students WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();

    header("Location: finance_students.php");
    exit;
}

/* ================= ADD PAYMENT ================= */
if (isset($_POST['add_payment'])) {

    $student_id   = (int)$_POST['student_id'];
    $amount       = (float)$_POST['amount'];
    $payment_for  = $_POST['payment_for'];
    $payment_date = $_POST['payment_date'];

    /* PREVENT DUPLICATE */
    $check = $conn->prepare("
        SELECT id FROM finance_students 
        WHERE student_id=? AND amount=? AND payment_date=? LIMIT 1
    ");
    $check->bind_param("ids", $student_id, $amount, $payment_date);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        header("Location: finance_students.php?error=duplicate");
        exit;
    }

    /* UNIQUE RECEIPT */
    $receipt_no = "RCPT-" . time();

    $stmt = $conn->prepare("
        INSERT INTO finance_students
        (receipt_no, student_id, payment_for, amount, payment_date)
        VALUES (?,?,?,?,?)
    ");

    $stmt->bind_param(
        "sisis",
        $receipt_no,
        $student_id,
        $payment_for,
        $amount,
        $payment_date
    );

    $stmt->execute();

    header("Location: finance_students.php?success=1");
    exit;
}

/* ================= FETCH STUDENTS ================= */
$students = $conn->query("
SELECT students.id, students.full_name, classes.class_name
FROM students
LEFT JOIN classes ON classes.id = students.class_id
ORDER BY students.full_name
");

/* ================= FETCH PAYMENTS ================= */
$payments = $conn->query("
SELECT finance_students.*, students.full_name
FROM finance_students
LEFT JOIN students ON students.id = finance_students.student_id
ORDER BY payment_date DESC
");
?>

<h1 class="school-title">LIGHT OF RUBAVU</h1>

<!-- ✅ EXIT BUTTON -->
<a href="finance.php" class="exit-btn">⬅ Exit</a>

<style>
body{
margin:0;
background:linear-gradient(135deg,#000,#ff0080);
font-family:Poppins;
color:white;
padding:30px;
}

.school-title{
text-align:center;
font-size:34px;
letter-spacing:6px;
margin-bottom:20px;
}

/* EXIT BUTTON */
.exit-btn{
position:fixed;
top:20px;
right:25px;
background:linear-gradient(135deg,#FFD700,#ff0080);
color:black;
padding:10px 22px;
border-radius:30px;
text-decoration:none;
font-weight:bold;
box-shadow:0 5px 15px rgba(0,0,0,0.4);
transition:0.3s;
}

.exit-btn:hover{
transform:scale(1.08);
background:linear-gradient(135deg,#ff0080,#FFD700);
}

/* CARD */
.card{
background:rgba(255,255,255,.15);
padding:25px;
border-radius:14px;
margin:20px auto;
max-width:1100px;
}

/* BUTTON */
.btn{
background:#0d6efd;
color:white;
padding:8px 15px;
border-radius:8px;
text-decoration:none;
border:none;
cursor:pointer;
}

.btn-delete{
background:#dc3545;
}

.btn-print{
background:#28a745;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:10px;
border-bottom:1px solid rgba(255,255,255,.2);
}

th{
background:rgba(255,255,255,.2);
}

/* INPUT */
input,select{
width:100%;
padding:10px;
margin-bottom:10px;
border-radius:8px;
border:none;
color:black;
}

/* ALERT */
.alert{
padding:10px;
margin-bottom:10px;
border-radius:8px;
}

.success{background:#28a745;}
.error{background:#dc3545;}
</style>

<div class="card">

<h3>Add Payment</h3>

<?php if(isset($_GET['success'])): ?>
<div class="alert success">✅ Payment saved successfully</div>
<?php endif; ?>

<?php if(isset($_GET['error'])): ?>
<div class="alert error">❌ Duplicate payment detected</div>
<?php endif; ?>

<form method="POST">

<select name="student_id" required>
<option value="">Select Student</option>
<?php while($s=$students->fetch_assoc()): ?>
<option value="<?= $s['id'] ?>">
<?= $s['full_name'] ?> (<?= $s['class_name'] ?>)
</option>
<?php endwhile; ?>
</select>

<select name="payment_for">
<option>School Fees</option>
<option>Uniform</option>
<option>Games</option>
</select>

<input type="number" name="amount" placeholder="Amount" required>

<input type="date" name="payment_date" required>

<button class="btn" name="add_payment">Save Payment</button>

</form>

</div>

<div class="card">

<h3>Payment Records</h3>

<table>
<tr>
<th>Receipt</th>
<th>Student</th>
<th>Purpose</th>
<th>Amount</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($p=$payments->fetch_assoc()): ?>
<tr>
<td><?= $p['receipt_no'] ?></td>
<td><?= $p['full_name'] ?></td>
<td><?= $p['payment_for'] ?></td>
<td>FRW <?= number_format($p['amount']) ?></td>
<td><?= $p['payment_date'] ?></td>
<td>

<a href="receipt.php?id=<?= $p['id'] ?>" class="btn btn-print" target="_blank">
Print
</a>

<a href="?delete=<?= $p['id'] ?>" 
class="btn btn-delete"
onclick="return confirm('Delete this payment?')">
Delete
</a>

</td>
</tr>
<?php endwhile; ?>

</table>

</div>