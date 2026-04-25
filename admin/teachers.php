<?php
include 'header.php';

/* ================= ADD / UPDATE TEACHER ================= */
if (isset($_POST['save_teacher'])) {

    $user_id        = (int)$_POST['user_id'];
    $full_name      = $_POST['full_name'];
    $gender         = $_POST['gender'];
    $phone          = $_POST['phone'];
    $dob            = $_POST['dob'];
    $admission_date = $_POST['admission_date'];
    $class_id       = !empty($_POST['class_id']) ? (int)$_POST['class_id'] : null;
    $teacher_id     = $_POST['teacher_id'] ?? '';

    /* PHOTO */
    $photo = $_POST['old_photo'] ?? '';
    if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === 0) {
        if (!is_dir("../uploads/teachers")) {
            mkdir("../uploads/teachers", 0777, true);
        }
        $photo = time().'_'.basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], "../uploads/teachers/".$photo);
    }

    /* ADD */
    if (empty($teacher_id)) {

        $stmt = $conn->prepare("
            INSERT INTO teachers
            (user_id, full_name, gender, phone, dob, admission_date, class_id, photo)
            VALUES (?,?,?,?,?,?,?,?)
        ");

        if (!$stmt) die("SQL ERROR: ".$conn->error);

        $stmt->bind_param(
            "isssssis",
            $user_id,
            $full_name,
            $gender,
            $phone,
            $dob,
            $admission_date,
            $class_id,
            $photo
        );

        $stmt->execute();
        $stmt->close();

    } 
    /* UPDATE */
    else {

        $stmt = $conn->prepare("
            UPDATE teachers SET
            full_name=?, gender=?, phone=?, dob=?, admission_date=?, class_id=?, photo=?
            WHERE id=?
        ");

        $stmt->bind_param(
            "sssssssi",
            $full_name,
            $gender,
            $phone,
            $dob,
            $admission_date,
            $class_id,
            $photo,
            $teacher_id
        );

        $stmt->execute();
        $stmt->close();
    }

    header("Location: teachers.php");
    exit;
}

/* ================= DELETE ================= */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $q = $conn->query("SELECT photo FROM teachers WHERE id=$id");
    $t = $q->fetch_assoc();

    if (!empty($t['photo']) && file_exists("../uploads/teachers/".$t['photo'])) {
        unlink("../uploads/teachers/".$t['photo']);
    }

    $stmt = $conn->prepare("DELETE FROM teachers WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: teachers.php");
    exit;
}

/* ================= FETCH ================= */
$teachers = $conn->query("
    SELECT 
        teachers.*,
        users.email,
        classes.class_name
    FROM teachers
    JOIN users ON users.id = teachers.user_id
    LEFT JOIN classes ON classes.id = teachers.class_id
    ORDER BY teachers.full_name
");

$users   = $conn->query("SELECT id,email FROM users ORDER BY email");
$classes = $conn->query("SELECT * FROM classes");

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $edit = $conn->query("SELECT * FROM teachers WHERE id=$id")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Teachers | Light of Rubavu</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;font-family:Poppins,sans-serif}

body{
    margin:0;
    background:
    linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.65)),
    url('https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1800&q=80')
    center/cover fixed;
    color:#fff;
}

.exit{
    position:fixed;
    top:20px;
    right:25px;
    background:#ff9800;
    padding:10px 24px;
    border-radius:30px;
    color:#fff;
    text-decoration:none;
    font-weight:600;
}

.wrapper{max-width:1300px;margin:auto;padding:40px}

.title{
    text-align:center;
    font-size:36px;
    font-weight:700;
    letter-spacing:10px; /* STRETCHED */
    margin-bottom:35px;
}

.card{
    background:rgba(255,255,255,.12);
    backdrop-filter:blur(14px);
    padding:25px;
    border-radius:16px;
    margin-bottom:30px;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:15px;
}

input,select{
    padding:11px;
    border:none;
    border-radius:8px;
}

button{
    background:#0d6efd;
    color:#fff;
    padding:12px 24px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
}

table{
    width:100%;
    border-collapse:collapse;
    font-size:14px;
}

th,td{padding:12px}
th{
    border-bottom:2px solid rgba(255,255,255,.3);
    text-transform:uppercase;
    font-size:13px;
}

tr{border-bottom:1px solid rgba(255,255,255,.15)}
tr:hover{background:rgba(255,255,255,.08)}

.photo{
    width:45px;
    height:45px;
    border-radius:50%;
    object-fit:cover;
}
</style>
</head>

<body>

<a href="dashboard.php" class="exit">Exit</a>

<div class="wrapper">

<div class="title">LIGHT OF RUBAVU</div>

<div class="card">
<h3><?= $edit?'Edit Teacher':'Add Teacher' ?></h3>

<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="teacher_id" value="<?= $edit['id'] ?? '' ?>">
<input type="hidden" name="old_photo" value="<?= $edit['photo'] ?? '' ?>">

<div class="form-grid">

<select name="user_id" required <?= $edit?'disabled':'' ?>>
<option value="">User Account</option>
<?php while($u=$users->fetch_assoc()): ?>
<option value="<?= $u['id'] ?>" <?= ($edit['user_id']??'')==$u['id']?'selected':'' ?>>
<?= $u['email'] ?>
</option>
<?php endwhile; ?>
</select>

<input name="full_name" placeholder="Full Name" required value="<?= $edit['full_name'] ?? '' ?>">
<select name="gender" required>
<option value="">Gender</option>
<option <?= ($edit['gender']??'')=='Male'?'selected':'' ?>>Male</option>
<option <?= ($edit['gender']??'')=='Female'?'selected':'' ?>>Female</option>
</select>

<input name="phone" placeholder="Phone" value="<?= $edit['phone'] ?? '' ?>">
<input type="date" name="dob" value="<?= $edit['dob'] ?? '' ?>">
<input type="date" name="admission_date" value="<?= $edit['admission_date'] ?? '' ?>">

<select name="class_id">
<option value="">Class</option>
<?php while($c=$classes->fetch_assoc()): ?>
<option value="<?= $c['id'] ?>" <?= ($edit['class_id']??'')==$c['id']?'selected':'' ?>>
<?= $c['class_name'] ?>
</option>
<?php endwhile; ?>
</select>

<input type="file" name="photo">

</div><br>
<button name="save_teacher">Save Teacher</button>
</form>
</div>

<div class="card">
<h3>Teachers List</h3>

<table>
<tr>
<th>Photo</th>
<th>Name</th>
<th>Email</th>
<th>Gender</th>
<th>Phone</th>
<th>DOB</th>
<th>Admission</th>
<th>Class</th>
<th>Created</th>
<th>Action</th>
</tr>

<?php while($t=$teachers->fetch_assoc()): ?>
<tr>
<td><?php if($t['photo']): ?><img src="../uploads/teachers/<?= $t['photo'] ?>" class="photo"><?php endif; ?></td>
<td><?= $t['full_name'] ?></td>
<td><?= $t['email'] ?></td>
<td><?= $t['gender'] ?></td>
<td><?= $t['phone'] ?></td>
<td><?= $t['dob'] ?></td>
<td><?= $t['admission_date'] ?></td>
<td><?= $t['class_name'] ?? '—' ?></td>
<td><?= date('Y-m-d', strtotime($t['created_at'])) ?></td>
<td>
<a href="?edit=<?= $t['id'] ?>">Edit</a> |
<a href="?delete=<?= $t['id'] ?>" onclick="return confirm('Delete teacher?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>

</div>

</div>
</body>
</html>
