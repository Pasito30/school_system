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
id,
full_name,
gender,
dob,
admission_date,
mother_phone,
father_phone,
class_id,
photo
FROM students
WHERE id=?
");

$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if (!$student) {
    header("Location: students.php");
    exit;
}

/* FETCH CLASSES */
$classes = $conn->query("SELECT id, class_name FROM classes ORDER BY class_name");

/* UPDATE STUDENT */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$full_name = $_POST['full_name'];
$gender = $_POST['gender'];
$dob = $_POST['dob'];
$admission_date = $_POST['admission_date'];
$mother_phone = $_POST['mother_phone'];
$father_phone = $_POST['father_phone'];
$class_id = $_POST['class_id'];

$photo = $student['photo'];

if (!empty($_FILES['photo']['name'])) {

$photo = time().'_'.$_FILES['photo']['name'];

move_uploaded_file(
$_FILES['photo']['tmp_name'],
"../uploads/students/".$photo
);

}

$update = $conn->prepare("
UPDATE students SET
full_name=?,
gender=?,
dob=?,
admission_date=?,
mother_phone=?,
father_phone=?,
class_id=?,
photo=?
WHERE id=?
");

$update->bind_param(
"ssssssisi",
$full_name,
$gender,
$dob,
$admission_date,
$mother_phone,
$father_phone,
$class_id,
$photo,
$student_id
);

$update->execute();

header("Location: students.php?updated=success");
exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Student</title>

<style>

body{
margin:0;
font-family:Poppins,Arial;
background:linear-gradient(rgba(0,0,0,.85),rgba(0,0,0,.85)),
url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f')
no-repeat center/cover fixed;
color:#fff;
}

/* PAGE CONTAINER */

.container{
max-width:950px;
margin:60px auto;
padding:35px;
background:rgba(255,255,255,.08);
border-radius:20px;
backdrop-filter:blur(14px);
box-shadow:0 15px 45px rgba(0,0,0,.6);
border:1px solid gold;
}

/* TITLE */

h2{
text-align:center;
margin-bottom:25px;
color:#ff69b4;
letter-spacing:2px;
}

/* GRID */

.form-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
}

/* LABEL */

label{
font-size:13px;
font-weight:600;
color:gold;
}

/* INPUT */

input,select{
width:100%;
padding:13px;
border-radius:8px;
border:none;
margin-top:5px;
}

/* BUTTON */

button{
width:100%;
padding:15px;
margin-top:30px;
border:none;
border-radius:10px;
background:linear-gradient(45deg,#ff69b4,gold);
font-weight:bold;
cursor:pointer;
font-size:16px;
}

/* PHOTO */

.photo-preview{
text-align:center;
margin-bottom:20px;
}

.photo-preview img{
width:110px;
height:110px;
border-radius:50%;
object-fit:cover;
border:3px solid gold;
}

/* BACK BUTTON */

.back{
position:fixed;
top:20px;
right:25px;
background:#ff69b4;
padding:10px 22px;
border-radius:30px;
text-decoration:none;
color:white;
font-weight:600;
}

</style>

</head>

<body>

<a href="students.php" class="back">Back</a>

<div class="container">

<h2>✏ Edit Student</h2>

<div class="photo-preview">

<?php if($student['photo']): ?>
<img src="../uploads/students/<?= $student['photo'] ?>">
<?php endif; ?>

</div>

<form method="POST" enctype="multipart/form-data">

<div class="form-grid">

<div>
<label>Full Name</label>
<input type="text" name="full_name" value="<?= htmlspecialchars($student['full_name']) ?>" required>
</div>

<div>
<label>Gender</label>
<select name="gender" required>
<option value="">Select Gender</option>
<option value="Male" <?= $student['gender']=="Male"?'selected':'' ?>>Male</option>
<option value="Female" <?= $student['gender']=="Female"?'selected':'' ?>>Female</option>
</select>
</div>

<div>
<label>Date of Birth</label>
<input type="date" name="dob" value="<?= $student['dob'] ?>">
</div>

<div>
<label>Date of Admission</label>
<input type="date" name="admission_date" value="<?= $student['admission_date'] ?>">
</div>

<div>
<label>Mother's Phone</label>
<input type="text" name="mother_phone" value="<?= htmlspecialchars($student['mother_phone']) ?>">
</div>

<div>
<label>Father's Phone</label>
<input type="text" name="father_phone" value="<?= htmlspecialchars($student['father_phone']) ?>">
</div>

<div>
<label>Class</label>
<select name="class_id" required>
<option value="">Select Class</option>

<?php while($c=$classes->fetch_assoc()): ?>

<option value="<?= $c['id'] ?>" <?= $student['class_id']==$c['id']?'selected':'' ?>>
<?= htmlspecialchars($c['class_name']) ?>
</option>

<?php endwhile; ?>

</select>
</div>

<div>
<label>Change Photo</label>
<input type="file" name="photo">
</div>

</div>

<button type="submit">Update Student</button>

</form>

</div>

</body>
</html>