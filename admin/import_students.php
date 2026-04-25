<?php
include '../config.php';

if(isset($_FILES['file']['tmp_name'])){

$file = fopen($_FILES['file']['tmp_name'],"r");

while(($data = fgetcsv($file,1000,",")) !== FALSE){

$full_name = $data[0];
$gender = $data[1];
$dob = $data[2];
$parent_name = $data[3];
$parent_phone = $data[4];

$stmt = $conn->prepare("
INSERT INTO students
(full_name,gender,dob,parent_name,parent_phone,status,created_at)
VALUES(?,?,?,?,?,'active',NOW())
");

$stmt->bind_param(
"sssss",
$full_name,
$gender,
$dob,
$parent_name,
$parent_phone
);

$stmt->execute();

}

fclose($file);

}

header("Location: students.php");
exit;
?>