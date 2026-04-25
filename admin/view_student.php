<?php
require 'header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: students.php");
    exit;
}

$student_id = (int)$_GET['id'];

/* FETCH STUDENT */

$stmt = $conn->prepare("
SELECT 
s.id,
s.full_name,
s.gender,
s.dob,
s.admission_date,
s.mother_phone,
s.father_phone,
s.photo,
c.class_name
FROM students s
LEFT JOIN classes c ON s.class_id = c.id
WHERE s.id=?
");

$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if(!$student){
header("Location: students.php");
exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Student Profile</title>

<style>

body{
margin:0;
font-family:Poppins,Arial;
background:linear-gradient(rgba(0,0,0,.85),rgba(0,0,0,.85)),
url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f')
no-repeat center/cover fixed;
color:#fff;
}

/* PROFILE CARD */

.container{
max-width:850px;
margin:60px auto;
padding:40px;
background:rgba(255,255,255,.08);
border-radius:20px;
backdrop-filter:blur(12px);
box-shadow:0 15px 40px rgba(0,0,0,.6);
border:1px solid gold;
}

/* TITLE */

h2{
text-align:center;
color:#ff69b4;
margin-bottom:30px;
}

/* PHOTO */

.photo{
text-align:center;
margin-bottom:20px;
}

.photo img{
width:130px;
height:130px;
border-radius:50%;
object-fit:cover;
border:4px solid gold;
}

/* INFO GRID */

.info{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
margin-top:20px;
}

/* CARD ITEM */

.item{
background:rgba(255,255,255,.05);
padding:15px;
border-radius:10px;
}

.label{
font-size:13px;
color:gold;
font-weight:600;
}

.value{
font-size:16px;
margin-top:5px;
}

/* BUTTONS */

.actions{
margin-top:30px;
text-align:center;
}

.btn{
padding:12px 25px;
border-radius:25px;
text-decoration:none;
font-weight:600;
margin:5px;
}

.back{
background:#ff69b4;
color:#fff;
}

.edit{
background:gold;
color:#000;
}

</style>

</head>

<body>

<div class="container">

<h2>🎓 Student Profile</h2>

<div class="photo">

<?php if($student['photo']): ?>

<img src="../uploads/students/<?= $student['photo'] ?>">

<?php else: ?>

<img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">

<?php endif; ?>

</div>

<div class="info">

<div class="item">
<div class="label">Full Name</div>
<div class="value"><?= htmlspecialchars($student['full_name']) ?></div>
</div>

<div class="item">
<div class="label">Gender</div>
<div class="value"><?= $student['gender'] ?></div>
</div>

<div class="item">
<div class="label">Date of Birth</div>
<div class="value"><?= $student['dob'] ?></div>
</div>

<div class="item">
<div class="label">Date of Admission</div>
<div class="value"><?= $student['admission_date'] ?></div>
</div>

<div class="item">
<div class="label">Class</div>
<div class="value"><?= htmlspecialchars($student['class_name']) ?></div>
</div>

<div class="item">
<div class="label">Mother Phone</div>
<div class="value"><?= htmlspecialchars($student['mother_phone']) ?></div>
</div>

<div class="item">
<div class="label">Father Phone</div>
<div class="value"><?= htmlspecialchars($student['father_phone']) ?></div>
</div>

</div>

<div class="actions">

<a href="students.php" class="btn back">⬅ Back</a>

<a href="edit_student.php?id=<?= $student['id'] ?>" class="btn edit">✏ Edit</a>

</div>

</div>

</body>
</html>