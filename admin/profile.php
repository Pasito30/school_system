<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth.php';

$id = intval($_GET['id']);

$stmt = $conn->prepare("
    SELECT u.full_name, u.email, u.role, u.status,
           p.phone, p.address, p.gender, p.avatar, p.bio
    FROM users u
    LEFT JOIN user_profiles p ON u.id = p.user_id
    WHERE u.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Teachers | Light of Rubavu</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: Arial, sans-serif;
    background-color: #bcf75eff;
    margin: 0;
    padding: 0;
}

h2 {
    text-align: center;
    margin-top: 20px;
    color: #333;
}

form {
    max-width: 600px;
    margin: 30px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

form input[type="text"],
form input[type="email"],
form input[type="file"],
form select,
form textarea {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
    font-size: 14px;
}

form textarea {
    resize: vertical;
    min-height: 80px;
}

form button {
    background-color: #4CAF50;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

form button:hover {
    background-color: #45a049;
}

img {
    display: block;
    margin: 0 auto 20px auto;
    border-radius: 50%;
    border: 3px solid #ddd;
    width: 120px;
    height: 120px;
    object-fit: cover;
}

label {
    font-weight: bold;
    display: block;
    margin-bottom: 5px;
    color: #555;
}

select option {
    padding: 5px;
}

p {
    color: red;
    text-align: center;
    font-weight: bold;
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

</style>
</head>
<a href="users.php" class="exit">Exit</a>

<h2>User Profile</h2>

<img src="../uploads/avatars/<?= htmlspecialchars($user['avatar']) ?>" width="120">

<form method="post" enctype="multipart/form-data">

Name:<br>
<input name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>"><br>

Email:<br>
<input value="<?= htmlspecialchars($user['email']) ?>" disabled><br>

Phone:<br>
<input name="phone" value="<?= htmlspecialchars($user['phone']) ?>"><br>

Address:<br>
<input name="address" value="<?= htmlspecialchars($user['address']) ?>"><br>

Gender:<br>
<select name="gender">
<option value="">--select--</option>
<option value="male" <?= $user['gender']=='male'?'selected':'' ?>>Male</option>
<option value="female" <?= $user['gender']=='female'?'selected':'' ?>>Female</option>
<option value="other" <?= $user['gender']=='other'?'selected':'' ?>>Other</option>
</select><br>

Bio:<br>
<textarea name="bio"><?= htmlspecialchars($user['bio']) ?></textarea><br>

Avatar:<br>
<input type="file" name="avatar"><br><br>

<button name="save">Save Profile</button>
</form>

<?php
if (isset($_POST['save'])) {

    // avatar upload
    $avatar = $user['avatar'];
    if (!empty($_FILES['avatar']['name'])) {
        $avatar = time().'_'.$_FILES['avatar']['name'];
        move_uploaded_file(
            $_FILES['avatar']['tmp_name'],
            "../uploads/avatars/".$avatar
        );
    }

    $stmt = $conn->prepare("
        UPDATE users SET full_name=? WHERE id=?
    ");
    $stmt->bind_param("si", $_POST['full_name'], $id);
    $stmt->execute();

    $stmt = $conn->prepare("
        UPDATE user_profiles
        SET phone=?, address=?, gender=?, bio=?, avatar=?
        WHERE user_id=?
    ");
    $stmt->bind_param(
        "sssssi",
        $_POST['phone'],
        $_POST['address'],
        $_POST['gender'],
        $_POST['bio'],
        $avatar,
        $id
    );
    $stmt->execute();

    header("Location: users.php");
}
?>
