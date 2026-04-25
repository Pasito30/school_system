<?php
include 'header.php';
if(isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM finance_students WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    echo json_encode(['status'=>'success']);
}
?>