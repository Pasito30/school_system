<?php
include 'header.php';
if(isset($_POST['student_id'])){
    $student_id = (int)$_POST['student_id'];
    $payment_for = $_POST['payment_for'];
    $amount = floatval($_POST['amount']);
    $payment_date = $_POST['payment_date'] ?? date('Y-m-d');

    $currentTerm = getCurrentTerm($conn);
    $term_id = $currentTerm['id'];

    $year = date('Y');
    $r = $conn->query("SELECT COUNT(*) total FROM finance_students");
    $num = $r->fetch_assoc()['total'] + 1;
    $receipt_no = "RCPT-$year-" . str_pad($num, 6, '0', STR_PAD_LEFT);

    $stmt = $conn->prepare("INSERT INTO finance_students
    (receipt_no, student_id, payment_for, amount, term_id, payment_date)
    VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("sisdis", $receipt_no, $student_id, $payment_for, $amount, $term_id, $payment_date);
    $stmt->execute();

    // fetch student name & class for response
    $student = $conn->query("SELECT s.full_name, c.class_name FROM students s LEFT JOIN classes c ON c.id = s.class_id WHERE s.id=$student_id")->fetch_assoc();

    echo json_encode([
        'status'=>'success',
        'id'=>$stmt->insert_id,
        'receipt_no'=>$receipt_no,
        'student_name'=>$student['full_name'],
        'class_name'=>$student['class_name'],
        'payment_for'=>$payment_for,
        'amount'=>$amount,
        'payment_date'=>$payment_date
    ]);
}
?>