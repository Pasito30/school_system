<?php
require '../config.php';

if (!isset($_GET['id'])) {
    header("Location: students.php");
    exit;
}

$student_id = (int)$_GET['id'];

/* ================= GET CURRENT STUDENT CLASS ================= */
$stmt = $conn->prepare("
    SELECT s.class_id, c.level
    FROM students s
    JOIN classes c ON c.id = s.class_id
    WHERE s.id = ?
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: students.php?error=student_not_found");
    exit;
}

$row = $result->fetch_assoc();
$current_level = (int)$row['level'];

/* ================= FIND NEXT CLASS ================= */
$next_level = $current_level + 1;

$stmt = $conn->prepare("
    SELECT id FROM classes WHERE level = ? LIMIT 1
");
$stmt->bind_param("i", $next_level);
$stmt->execute();
$next_class = $stmt->get_result();

/* ================= PROMOTE STUDENT ================= */
if ($next_class->num_rows === 1) {

    $next_class_id = (int)$next_class->fetch_assoc()['id'];

    $stmt = $conn->prepare("
        UPDATE students SET class_id = ? WHERE id = ?
    ");
    $stmt->bind_param("ii", $next_class_id, $student_id);
    $stmt->execute();

    header("Location: students.php?msg=promoted");
    exit;
}

/* ================= NO NEXT CLASS ================= */
header("Location: students.php?msg=top_class");
exit;
