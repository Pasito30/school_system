<?php
session_start();
require '../config.php';

$user_id = $_SESSION['user_id'];

if(isset($_POST['save_theme'])){
    $theme = $_POST['theme'];

    $stmt = $conn->prepare("UPDATE users SET theme=? WHERE id=?");
    $stmt->bind_param("si", $theme, $user_id);
    $stmt->execute();

    header("Location: appearance_settings.php?success=1");
    exit;
}

$stmt = $conn->prepare("SELECT theme FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$current = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Appearance Settings</title>
<style>
body{
    font-family:Inter,sans-serif;
    background:#f4f6f9;
    padding:40px;
}
.card{
    max-width:500px;
    background:#fff;
    padding:25px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,.1);
}
button{
    background:#0d6efd;
    color:#fff;
    padding:10px 18px;
    border:none;
    border-radius:8px;
    font-weight:600;
}
</style>
</head>
<body>

<div class="card">
<h2>🎨 Appearance</h2>

<form method="POST">
<label>
<input type="radio" name="theme" value="dark" <?= $current['theme']=='dark'?'checked':'' ?>>
 Dark Theme
</label><br><br>

<label>
<input type="radio" name="theme" value="light" <?= $current['theme']=='light'?'checked':'' ?>>
 Light Theme
</label><br><br>

<button name="save_theme">Save Theme</button>
</form>
</div>

</body>
</html>
