<?php
include 'header.php';

/* ================= DELETE STUDENT ================= */
if(isset($_GET['delete'])){
$id = (int)$_GET['delete'];

$stmt = $conn->prepare("DELETE FROM students WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: students.php");
exit;
}

/* ================= MAKE STUDENT INACTIVE ================= */
if(isset($_GET['inactive'])){
$id = (int)$_GET['inactive'];

$stmt = $conn->prepare("UPDATE students SET status='inactive' WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: students.php");
exit;
}

/* ================= ADD STUDENT ================= */
if (isset($_POST['add_student'])) {

$full_name     = $_POST['full_name'];
$gender        = $_POST['gender'];
$dob           = $_POST['dob'];
$admission_date= $_POST['admission_date'];
$mother_phone  = $_POST['mother_phone'];
$father_phone  = $_POST['father_phone'];
$class_id      = (int)$_POST['class_id'];

$photo = '';

if (!empty($_FILES['photo']['name'])) {

if (!is_dir("../uploads/students")) {
mkdir("../uploads/students",0777,true);
}

$photo = time().'_'.basename($_FILES['photo']['name']);

move_uploaded_file(
$_FILES['photo']['tmp_name'],
"../uploads/students/".$photo
);
}

$stmt = $conn->prepare("
INSERT INTO students
(full_name,gender,dob,admission_date,mother_phone,father_phone,class_id,photo,status,created_at)
VALUES (?,?,?,?,?,?,?,?,'active',NOW())
");

$stmt->bind_param(
"ssssssis",
$full_name,
$gender,
$dob,
$admission_date,
$mother_phone,
$father_phone,
$class_id,
$photo
);

$stmt->execute();

header("Location: students.php");
exit;
}

/* ================= SEARCH FILTER ================= */

$where = [];

if(!empty($_GET['search'])){
$search = $conn->real_escape_string($_GET['search']);
$where[] = "s.full_name LIKE '%$search%'";
}

if(!empty($_GET['class_filter'])){
$class_filter = (int)$_GET['class_filter'];
$where[] = "s.class_id = $class_filter";
}

$whereSQL = "";
if($where){
$whereSQL = "WHERE ".implode(" AND ",$where);
}

/* ================= FETCH STUDENTS ================= */

$students = $conn->query("
SELECT 
s.id,
s.full_name,
s.gender,
s.dob,
s.admission_date,
s.mother_phone,
s.father_phone,
s.photo,
s.created_at,
s.status,
c.class_name
FROM students s
LEFT JOIN classes c ON c.id = s.class_id
$whereSQL
ORDER BY s.created_at DESC
");

/* ================= FETCH CLASSES ================= */

$classes = $conn->query("
SELECT id,class_name 
FROM classes 
ORDER BY class_name
");

/* ================= STUDENT COUNT ================= */

$count = $conn->query("SELECT COUNT(*) total FROM students")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html>
<head>
<title>Students</title>

<style>

body{
margin:0;
font-family:Poppins,Arial;
background:#111;
color:#fff;
}

/* MAIN */
.content{
padding:35px;
max-width:1400px;
margin:auto;
}

/* HEADER */
.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
}

.header h2{
letter-spacing:5px;
color:#ff69b4;
}

/* EXIT BUTTON */
.exit{
padding:10px 25px;
background:#dc3545;
border-radius:30px;
color:#fff;
text-decoration:none;
}

/* CARD */
.card{
background:rgba(255,255,255,.05);
border:1px solid gold;
padding:25px;
border-radius:20px;
margin-bottom:30px;
}

/* GRID FORM */
.form-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:15px;
}

input,select{
padding:12px;
border-radius:8px;
border:none;
}

/* BUTTON */
button{
padding:12px 20px;
background:#ff69b4;
border:none;
color:#fff;
border-radius:8px;
cursor:pointer;
}

/* SEARCH FORM */
.search-box{
display:flex;
gap:10px;
margin-bottom:15px;
flex-wrap:wrap;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:12px;
border-bottom:1px solid rgba(255,255,255,.2);
text-align:left;
}

th{
background:rgba(255,215,0,.2);
}

tr:hover{
background:rgba(255,255,255,.05);
}

/* PHOTO */
.photo{
width:50px;
height:50px;
border-radius:50%;
object-fit:cover;
}

/* ACTIONS */
.actions{
display:flex;
gap:6px;
}

.action-btn{
padding:6px 12px;
border-radius:6px;
text-decoration:none;
color:#fff;
font-size:12px;
}

.edit{background:#ffc107;color:#000;}
.view{background:#198754;}
.delete{background:#dc3545;}
.inactive{background:#6f42c1;}

.active-status{
color:#00ff9c;
font-weight:bold;
}

.inactive-status{
color:#ff6b6b;
font-weight:bold;
}

.counter{
color:gold;
font-weight:bold;
margin-bottom:10px;
}

</style>
</head>

<body>

<div class="content">

<div class="header">
<h2>STUDENT MANAGEMENT</h2>
<a href="dashboard.php" class="exit">Exit</a>
</div>

<!-- IMPORT STUDENTS -->
<div class="card">
<h3>Import Students (Excel / CSV)</h3>

<form action="import_students.php" method="POST" enctype="multipart/form-data">

<input type="file" name="file" required>

<br><br>

<button type="submit">Upload File</button>

</form>
</div>

<!-- ADD STUDENT -->
<div class="card">

<h3>Add New Student</h3>

<form method="POST" enctype="multipart/form-data">

<div class="form-grid">

<input name="full_name" placeholder="Student Full Name" required>

<select name="gender" required>
<option value="">Gender</option>
<option>Male</option>
<option>Female</option>
</select>

<input type="date" name="dob" required>

<input type="date" name="admission_date" required>

<input name="mother_phone" placeholder="Mother Phone Number" required>

<input name="father_phone" placeholder="Father Phone Number" required>

<select name="class_id" required>

<option value="">Select Class</option>

<?php while($c = $classes->fetch_assoc()): ?>

<option value="<?= $c['id'] ?>">
<?= $c['class_name'] ?>
</option>

<?php endwhile; ?>

</select>

<input type="file" name="photo">

</div>

<br>

<button name="add_student">Save Student</button>

</form>

</div>

<!-- STUDENT TABLE -->
<div class="card">

<h3>All Students</h3>

<p class="counter">Total Students: <?= $count ?></p>

<form method="GET" class="search-box">

<input 
type="text" 
name="search" 
placeholder="Search student name..."
value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>"
>

<select name="class_filter">

<option value="">All Classes</option>

<?php
$cls = $conn->query("SELECT id,class_name FROM classes ORDER BY class_name");
while($cl = $cls->fetch_assoc()):
?>

<option value="<?= $cl['id'] ?>"
<?= (isset($_GET['class_filter']) && $_GET['class_filter']==$cl['id']) ? 'selected' : '' ?>>

<?= $cl['class_name'] ?>

</option>

<?php endwhile; ?>

</select>

<button type="submit">Search</button>

<a href="students.php" style="background:#ffc107;padding:10px 15px;border-radius:8px;text-decoration:none;color:black;">
Reset
</a>

</form>

<table>

<tr>

<th>Photo</th>
<th>Name</th>
<th>Gender</th>
<th>Class</th>
<th>DOB</th>
<th>Admission</th>
<th>Mother</th>
<th>Father</th>
<th>Status</th>
<th>Actions</th>

</tr>

<?php while($s = $students->fetch_assoc()): ?>

<tr>

<td>

<?php if($s['photo']): ?>

<img src="../uploads/students/<?= $s['photo'] ?>" class="photo">

<?php endif; ?>

</td>

<td><?= htmlspecialchars($s['full_name']) ?></td>

<td><?= $s['gender'] ?></td>

<td><?= $s['class_name'] ?></td>

<td><?= date('d M Y',strtotime($s['dob'])) ?></td>

<td><?= date('d M Y',strtotime($s['admission_date'])) ?></td>

<td><?= htmlspecialchars($s['mother_phone']) ?></td>

<td><?= htmlspecialchars($s['father_phone']) ?></td>

<td>

<?php if($s['status']=='active'): ?>

<span class="active-status">Active</span>

<?php else: ?>

<span class="inactive-status">Inactive</span>

<?php endif; ?>

</td>

<td>

<div class="actions">

<a href="edit_student.php?id=<?= $s['id'] ?>" class="action-btn edit">Edit</a>

<a href="view_student.php?id=<?= $s['id'] ?>" class="action-btn view">View</a>

<a href="?inactive=<?= $s['id'] ?>" class="action-btn inactive">
Deactivate
</a>

<a href="?delete=<?= $s['id'] ?>"
onclick="return confirm('Delete student?')"
class="action-btn delete">
Delete
</a>

</div>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

</body>
</html>