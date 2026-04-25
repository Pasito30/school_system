<?php
require '../config.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=games_report.xls");

$q=$conn->query("
SELECT s.full_name,c.class_name,
SUM(f.amount) paid
FROM students s
LEFT JOIN classes c ON c.id=s.class_id
LEFT JOIN finance_students f
ON f.student_id=s.id AND f.payment_for='Games'
WHERE s.status='active'
GROUP BY s.id
");

echo "Student\tClass\tPaid\n";

while($r=$q->fetch_assoc()){
echo $r['full_name']."\t".$r['class_name']."\t".$r['paid']."\n";
}
?>