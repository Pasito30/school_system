<?php
require '../config.php';
require '../auth.php';

define('TERM_FEE', 35000);
define('UNIFORM_FEE', 10000);
define('GAMES_FEE', 12000);

/* Get students */
$students = $conn->query("
    SELECT s.id, s.full_name, c.class_name
    FROM students s
    LEFT JOIN classes c ON s.class_id = c.id
    ORDER BY c.class_name, s.full_name
");

/* Get payments grouped */
$payments = [];
$q = $conn->query("
    SELECT student_id, payment_for, SUM(amount) total
    FROM finance_students
    GROUP BY student_id, payment_for
");
while ($p = $q->fetch_assoc()) {
    $payments[$p['student_id']][$p['payment_for']] = $p['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Finance Report</title>
<style>
body{
    font-family:Arial;
    background:#f4f6f9;
}
.wrapper{
    max-width:1200px;
    margin:40px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
}
h2{
    color:#0d6efd;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th,td{
    padding:10px;
    border-bottom:1px solid #ddd;
    font-size:14px;
}
th{
    background:#198754;
    color:#fff;
}
.bad{
    color:#dc3545;
    font-weight:bold;
}
.good{
    color:#198754;
    font-weight:bold;
}
</style>
</head>

<body>
<div class="wrapper">
<h2>📊 Students Finance Report</h2>

<table>
<tr>
    <th>Student</th>
    <th>Class</th>
    <th>School Fees (3 Terms)</th>
    <th>Uniform</th>
    <th>Games</th>
    <th>Trip</th>
    <th>Total Outstanding</th>
</tr>

<?php while($s = $students->fetch_assoc()):
    $sid = $s['id'];

    $school_paid = $payments[$sid]['school_fee'] ?? 0;
    $uniform_paid = $payments[$sid]['uniform'] ?? 0;
    $games_paid   = $payments[$sid]['games'] ?? 0;
    $trip_paid    = $payments[$sid]['trip'] ?? 0;

    $school_expected = TERM_FEE * 3;
    $uniform_expected = UNIFORM_FEE;
    $games_expected = GAMES_FEE;

    $school_out = max($school_expected - $school_paid, 0);
    $uniform_out = max($uniform_expected - $uniform_paid, 0);
    $games_out = max($games_expected - $games_paid, 0);

    $total_out = $school_out + $uniform_out + $games_out;
?>
<tr>
    <td><?= htmlspecialchars($s['full_name']) ?></td>
    <td><?= htmlspecialchars($s['class_name']) ?></td>
    <td class="<?= $school_out ? 'bad':'good' ?>">FRW <?= number_format($school_out) ?></td>
    <td class="<?= $uniform_out ? 'bad':'good' ?>">FRW <?= number_format($uniform_out) ?></td>
    <td class="<?= $games_out ? 'bad':'good' ?>">FRW <?= number_format($games_out) ?></td>
    <td>FRW <?= number_format($trip_paid) ?></td>
    <td class="<?= $total_out ? 'bad':'good' ?>">FRW <?= number_format($total_out) ?></td>
</tr>
<?php endwhile; ?>

</table>
</div>
</body>
</html>
