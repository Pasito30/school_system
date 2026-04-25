<?php
session_start();
require '../config.php';

/* Admin only */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ADD FEE */
if (isset($_POST['add_fee'])) {
    $stmt = $conn->prepare("INSERT INTO fees (title, amount) VALUES (?,?)");
    $stmt->bind_param("si", $_POST['title'], $_POST['amount']);
    $stmt->execute();
    header("Location: fees.php");
    exit;
}

/* RECORD PAYMENT */
if (isset($_POST['add_payment'])) {
    $stmt = $conn->prepare("
        INSERT INTO payments (student_id, fee_id, amount_paid, payment_date)
        VALUES (?,?,?,?)
    ");
    $stmt->bind_param(
        "iiis",
        $_POST['student_id'],
        $_POST['fee_id'],
        $_POST['amount_paid'],
        $_POST['payment_date']
    );
    $stmt->execute();
    header("Location: fees.php");
    exit;
}

/* FETCH DATA */
$fees = $conn->query("SELECT * FROM fees ORDER BY title");
$students = $conn->query("SELECT id, full_name FROM students ORDER BY full_name");

$payments = $conn->query("
    SELECT payments.*, students.full_name, fees.title
    FROM payments
    JOIN students ON students.id = payments.student_id
    JOIN fees ON fees.id = payments.fee_id
    ORDER BY payments.payment_date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Fees & Payments</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Inter',sans-serif;
    background:#f4f6f9;
}
.header{
    background:#0d6efd;
    color:white;
    padding:20px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.header a{
    background:#dc3545;
    color:white;
    padding:10px 16px;
    border-radius:6px;
    text-decoration:none;
    font-weight:600;
}
.wrapper{
    max-width:1200px;
    margin:40px auto;
}
.card{
    background:white;
    padding:25px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,.12);
    margin-bottom:30px;
}
h2{
    margin-top:0;
}
.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}
label{
    font-size:13px;
    font-weight:600;
}
input,select{
    width:100%;
    padding:10px;
    border-radius:6px;
    border:1px solid #ccc;
}
button{
    background:#0d6efd;
    color:white;
    border:none;
    padding:12px 18px;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
}
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:12px;
    text-align:left;
}
th{
    border-bottom:2px solid #ddd;
}
tr{
    border-bottom:1px solid #eee;
}
.badge{
    background:#198754;
    color:white;
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
}
</style>
</head>

<body>

<div class="header">
    <h1>Fees & Payments</h1>
    <a href="settings.php">← Back</a>
</div>

<div class="wrapper">

<!-- ADD FEES -->
<div class="card">
<h2>Add Fee / Charge</h2>

<form method="POST">
<div class="form-grid">
<div>
<label>Title (School Fees, Uniform, Books)</label>
<input name="title" required>
</div>
<div>
<label>Amount (FRW)</label>
<input type="number" name="amount" required>
</div>
</div>
<br>
<button name="add_fee">Save Fee</button>
</form>
</div>

<!-- RECORD PAYMENT -->
<div class="card">
<h2>Record Payment</h2>

<form method="POST">
<div class="form-grid">

<div>
<label>Student</label>
<select name="student_id" required>
<option value="">Select student</option>
<?php while($s=$students->fetch_assoc()): ?>
<option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['full_name']) ?></option>
<?php endwhile; ?>
</select>
</div>

<div>
<label>Fee</label>
<select name="fee_id" required>
<option value="">Select fee</option>
<?php mysqli_data_seek($fees,0); while($f=$fees->fetch_assoc()): ?>
<option value="<?= $f['id'] ?>"><?= $f['title'] ?> (<?= $f['amount'] ?> FRW)</option>
<?php endwhile; ?>
</select>
</div>

<div>
<label>Amount Paid</label>
<input type="number" name="amount_paid" required>
</div>

<div>
<label>Payment Date</label>
<input type="date" name="payment_date" required>
</div>

</div>
<br>
<button name="add_payment">Record Payment</button>
</form>
</div>

<!-- PAYMENT HISTORY -->
<div class="card">
<h2>Payment History</h2>

<table>
<tr>
<th>Student</th>
<th>Fee</th>
<th>Amount</th>
<th>Date</th>
</tr>

<?php while($p=$payments->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($p['full_name']) ?></td>
<td><?= htmlspecialchars($p['title']) ?></td>
<td><span class="badge"><?= number_format($p['amount_paid']) ?> FRW</span></td>
<td><?= $p['payment_date'] ?></td>
</tr>
<?php endwhile; ?>

</table>
</div>

</div>
</body>
</html>
   