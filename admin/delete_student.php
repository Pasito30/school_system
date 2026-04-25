<?php
require 'header.php'; // ensures DB connection + auth

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: students.php");
    exit;
}

$student_id = (int)$_GET['id'];

/* OPTIONAL: remove student photo */
$get = $conn->prepare("SELECT photo FROM students WHERE id=?");
$get->bind_param("i", $student_id);
$get->execute();
$result = $get->get_result();

if ($row = $result->fetch_assoc()) {
    if (!empty($row['photo']) && file_exists("../uploads/students/".$row['photo'])) {
        unlink("../uploads/students/".$row['photo']);
    }
}

/* PERMANENT DELETE */
$delete = $conn->prepare("DELETE FROM students WHERE id=?");
$delete->bind_param("i", $student_id);
$delete->execute();

header("Location: students.php?deleted=success");
exit;
