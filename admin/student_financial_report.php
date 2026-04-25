<?php
require '../config.php';
require '../auth.php';

define('TERM_FEE',35000);
define('UNIFORM',10000);
define('GAMES',12000);

$students = $conn->query("
SELECT s.id,s.full_name,c.class_name
FROM students s
LEFT JOIN classes c ON s.class_id=c.id
");

$pay=[];
$q=$conn->query("
SELECT student_id,payment_for,SUM(amount) total
FROM finance_students
GROUP BY student_id,payment_for
");
while($r=$q->fetch_assoc()){
$pay[$r['student_id']][$r['payment_for']]=$r['total'];
}
?>

<h2>📊 Student Financial Report</h2>

<table>
<tr>
<th>Student</th>
<th>Class</th>
<th>Outstanding (FRW)</th>
</tr>

<?php while($s=$students->fetch_assoc()):
$id=$s['id'];

$school=max((TERM_FEE*3)-($pay[$id]['school_fee']??0),0);
$uniform=max(UNIFORM-($pay[$id]['uniform']??0),0);
$games=max(GAMES-($pay[$id]['games']??0),0);

$total=$school+$uniform+$games;
?>
<tr>
<td><?= $s['full_name'] ?></td>
<td><?= $s['class_name'] ?></td>
<td><?= number_format($total) ?></td>
</tr>
<?php endwhile ?>
</table>
