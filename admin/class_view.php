<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'header.php';

if (!isset($_GET['id'])) {
    echo "Class ID missing";
    exit;
}

$class_id = (int)$_GET['id'];

/* FETCH CLASS */
$class_q = $conn->prepare("SELECT class_name FROM classes WHERE id=?");
$class_q->bind_param("i", $class_id);
$class_q->execute();
$class = $class_q->get_result()->fetch_assoc();

if (!$class) {
    echo "Class not found";
    exit;
}

/* FETCH STUDENTS */
$students = $conn->prepare("SELECT * FROM students WHERE class_id=?");
$students->bind_param("i", $class_id);
$students->execute();
$result = $students->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>LIGHT OF RUBAVU SCHOOL | Class Students</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:url('https://images.unsplash.com/photo-1509062522246-3755977927d7')
    no-repeat center center fixed;
    background-size:cover;
    margin:0;
}
.overlay{
    min-height:100vh;
    background:rgba(0,0,0,0.75);
    padding:30px;
    color:white;
}
.container{
    max-width:1200px;
    margin:auto;
}

/* HEADER */
.school-title{
    text-align:center;
    font-size:28px;
    font-weight:700;
    letter-spacing:1px;
    margin-bottom:10px;
}
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}
.class-name{
    font-size:20px;
    font-weight:600;
}
.back{
    background:#0d6efd;
    padding:10px 16px;
    border-radius:6px;
    color:white;
    text-decoration:none;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    background:rgba(0,0,0,0.35);
}
th,td{
    padding:14px;
    border-bottom:1px solid rgba(255,255,255,0.2);
    text-align:center;
}
th{
    background:rgba(0,0,0,0.6);
    font-weight:600;
    letter-spacing:.5px;
}
tr:hover{
    background:rgba(255,255,255,0.15);
}

/* BUTTONS */
.btn{
    padding:6px 12px;
    border-radius:5px;
    color:white;
    text-decoration:none;
    font-size:13px;
    display:inline-block;
}
.edit{background:#198754;}
.delete{background:#dc3545;}
</style>
</head>

<body>
<div class="overlay">
<div class="container">

<!-- SCHOOL TITLE -->
<div class="school-title">
    🌟 LIGHT OF RUBAVU SCHOOL 🌟
</div>

<!-- CLASS HEADER -->
<div class="header">
    <div class="class-name">
        📘 Class: <?= htmlspecialchars($class['class_name']) ?>
    </div>
    <a class="back" href="classes.php">⬅ Back to Classes</a>
</div>

<!-- STUDENTS TABLE -->
<table>
<tr>
    <th>Student Name</th>
    <th>Gender</th>
    <th>Parent Name</th>
    <th>Parent Phone</th>
    <th>Actions</th>
</tr>

<?php if ($result->num_rows == 0): ?>
<tr>
    <td colspan="5">No students in this class</td>
</tr>
<?php endif; ?>

<?php while($s = $result->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($s['full_name']) ?></td>
    <td><?= htmlspecialchars($s['gender']) ?></td>
    <td><?= htmlspecialchars($s['parent_name']) ?></td>
    <td><?= htmlspecialchars($s['parent_phone']) ?></td>
    <td>
        <a class="btn edit" href="students.php?edit=<?= $s['id'] ?>">✏ Edit</a>
        <a class="btn delete"
           href="students.php?delete=<?= $s['id'] ?>"
           onclick="return confirm('Delete student?')">🗑 Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

</div>
</div>
</body>
</html>
