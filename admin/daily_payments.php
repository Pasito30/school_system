<?php
require '../config.php';
require '../auth.php';

$daily = $conn->query("
    SELECT DATE(payment_date) pay_date, SUM(amount) total
    FROM finance_students
    GROUP BY DATE(payment_date)
    ORDER BY pay_date DESC
");
?>

<h2>📆 Daily Payments</h2>

<table>
<tr><th>Date</th><th>Total (FRW)</th></tr>
<?php while($d=$daily->fetch_assoc()): ?>
<tr>
<td><?= $d['pay_date'] ?></td>
<td><?= number_format($d['total']) ?></td>
</tr>
<?php endwhile ?>
</table>
