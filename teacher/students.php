<?php
session_start();
include '../config.php';

if (empty($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: ../login.php');
    exit;
}

$teacher_id = $_SESSION['user_id'];

// Fetch students assigned to this teacher
$stmt = $conn->prepare("SELECT * FROM students WHERE teacher_id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Students</title>
</head>
<body>
    <h1>My Students</h1>
    <a href="teacher_dashboard.php">Back to Dashboard</a>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Class</th>
            <th>Parent Contact</th>
        </tr>
        <?php while($student = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $student['id'] ?></td>
                <td><?= htmlspecialchars($student['name']) ?></td>
                <td><?= htmlspecialchars($student['class']) ?></td>
                <td><?= htmlspecialchars($student['parent_contact']) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
