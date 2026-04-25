<?php
session_start();
include '../config.php'; // DB connection

// Check login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: ../login.php');
    exit;
}

$teacher_id = $_SESSION['user_id'];

// Fetch teacher info
$stmt = $conn->prepare("
    SELECT users.email, teachers.full_name, teachers.gender, teachers.phone, teachers.dob, teachers.photo, teachers.background
    FROM teachers
    JOIN users ON users.id = teachers.user_id
    WHERE teachers.user_id = ?
");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$teacher = $stmt->get_result()->fetch_assoc();

// Handle profile update
if (isset($_POST['save_profile'])) {
    $full_name = $_POST['full_name'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];

    $photo = $teacher['photo'];
    if (!empty($_FILES['photo']['name'])) {
        $dir = "../uploads/teachers/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $photo = time().'_'.basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $dir.$photo);
    }

    $background = $_POST['background'] ?? $teacher['background'];

    // Update teachers table
    $stmt = $conn->prepare("
        UPDATE teachers SET full_name=?, gender=?, phone=?, dob=?, photo=?, background=? WHERE user_id=?
    ");
    $stmt->bind_param("ssssssi", $full_name, $gender, $phone, $dob, $photo, $background, $teacher_id);
    $stmt->execute();

    // Update email
    $stmt = $conn->prepare("UPDATE users SET email=? WHERE id=?");
    $stmt->bind_param("si", $email, $teacher_id);
    $stmt->execute();

    // Change password if provided
    if (!empty($_POST['password'])) {
        $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $password_hash, $teacher_id);
        $stmt->execute();
    }

    header("Location: settings.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Settings | Light of Rubavu School</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body{
    font-family:'Inter',sans-serif;
    background: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f') no-repeat center center fixed;
    background-size:cover;
    margin:0;
    color:#fff;
}
.wrapper{
    max-width:1000px;
    margin:auto;
    padding:40px;
}
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:40px;
}
.header h1{margin:0;font-size:32px;}
.exit{
    background:#dc3545;
    color:white;
    padding:10px 16px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
}
.card{
    background:rgba(0,0,0,.6);
    padding:25px;
    border-radius:16px;
    margin-bottom:25px;
}
.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}
.form-grid > div{
    display:flex;
    flex-direction:column;
}
label{margin-bottom:6px;font-size:14px;opacity:.9;}
input,select{padding:10px;border-radius:6px;border:none;font-size:14px;}
button{
    padding:12px 22px;
    border:none;
    border-radius:8px;
    background:#0d6efd;
    color:white;
    font-weight:600;
    cursor:pointer;
}
.photo-preview{
    width:60px;
    height:60px;
    border-radius:50%;
    object-fit:cover;
    margin-top:5px;
}
</style>
</head>
<body>

<div class="header">
    <h1>LIGHT OF RUBAVU SCHOOL - Settings</h1>
    <div>
        <a href="dashboard.php" class="exit">Back</a>
        <a href="../logout.php" class="exit" style="margin-left:10px;">Logout</a>
    </div>
</div>

<div class="wrapper">
<div class="card">
<h3>Update Profile</h3>
<?php if(isset($_GET['success'])): ?>
<p style="color:#0d6efd;">Profile updated successfully!</p>
<?php endif; ?>
<form method="POST" enctype="multipart/form-data">
<div class="form-grid">

<div>
<label>Full Name</label>
<input type="text" name="full_name" value="<?= htmlspecialchars($teacher['full_name']) ?>" required>
</div>

<div>
<label>Email</label>
<input type="email" name="email" value="<?= htmlspecialchars($teacher['email']) ?>" required>
</div>

<div>
<label>Password (Leave blank to keep current)</label>
<input type="password" name="password">
</div>

<div>
<label>Gender</label>
<select name="gender" required>
<option value="">Select Gender</option>
<option value="Male" <?= ($teacher['gender']=='Male')?'selected':'' ?>>Male</option>
<option value="Female" <?= ($teacher['gender']=='Female')?'selected':'' ?>>Female</option>
</select>
</div>

<div>
<label>Phone</label>
<input type="text" name="phone" value="<?= htmlspecialchars($teacher['phone']) ?>" required>
</div>

<div>
<label>Date of Birth</label>
<input type="date" name="dob" value="<?= $teacher['dob'] ?>" required>
</div>

<div>
<label>Profile Photo</label>
<input type="file" name="photo">
<?php if($teacher['photo']): ?>
<img src="../uploads/teachers/<?= htmlspecialchars($teacher['photo']) ?>" class="photo-preview">
<?php endif; ?>
</div>

<div>
<label>Dashboard Background</label>
<select name="background">
<option value="">Default</option>
<option value="bg1" <?= ($teacher['background']=='bg1')?'selected':'' ?>>Background 1</option>
<option value="bg2" <?= ($teacher['background']=='bg2')?'selected':'' ?>>Background 2</option>
<option value="bg3" <?= ($teacher['background']=='bg3')?'selected':'' ?>>Background 3</option>
</select>
</div>

</div>
<br>
<button name="save_profile">Save Changes</button>
</form>
</div>
</div>

</body>
</html>
