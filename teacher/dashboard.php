<?php
session_start();
include '../config.php'; // DB connection

// Check login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: ../login.php');
    exit;
}

$teacher_id = $_SESSION['user_id'];

// Fetch classes assigned to this teacher
$stmt = $conn->prepare("
    SELECT classes.id, classes.class_name
    FROM teachers
    LEFT JOIN classes ON classes.id = teachers.class_id
    WHERE teachers.user_id = ?
");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$classes = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Dashboard | Light of Rubavu School</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body{
    font-family:'Inter',sans-serif;
    background:url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f') no-repeat center center fixed;
    background-size:cover;
    margin:0;
    color:#fff;
}
.wrapper{
    max-width:1200px;
    margin:auto;
    padding:40px;
}
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:40px;
}
.header-left h1{
    margin:0;
    font-size:32px;
}
.header-left p{
    margin-top:5px;
    opacity:.9;
}
.card{
    background:rgba(0,0,0,.6);
    padding:25px;
    border-radius:16px;
    margin-bottom:25px;
}
.card a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
}
.exit, .settings-btn{
    padding:10px 16px;
    border-radius:8px;
    color:white;
    font-weight:600;
    text-decoration:none;
}
.exit{
    background:#dc3545;
    position:fixed;
    top:20px;
    right:30px;
}
.settings-btn{
    background:#0d6efd;
    top:100px;
    right:70x;

}

/* Classes list */
ul{
    list-style:none;
    padding-left:0;
}
ul li{
    margin-bottom:10px;
}
ul li a{
    padding:8px 12px;
    display:inline-block;
    background:rgba(255,255,255,0.1);
    border-radius:6px;
}
ul li a:hover{
    background:rgba(255,255,255,0.2);
}
</style>
</head>
<body>

<!-- Exit and Settings buttons -->
<a href="../logout.php" class="exit">Logout</a>
<a href="settings.php" class="settings-btn" style="position:fixed; top:20px; left:30px;">Settings ⚙️</a>

<div class="wrapper">
<div class="header header-left">
    <div>
        <h1>LIGHT OF RUBAVU SCHOOL</h1>
        <p>Teacher Dashboard</p>
    </div>
</div>

<div class="card">
<h3>Your Classes</h3>
<ul>
<?php while($c = $classes->fetch_assoc()): ?>
<li><a href="class_view.php?id=<?= $c['id'] ?>"><?= htmlspecialchars($c['class_name']) ?></a></li>
<?php endwhile; ?>
</ul>
</div>

</div>
</body>
</html>
