<?php
session_start();
require '../config.php';

if (isset($_POST['save_language'])) {
    $language = $_POST['language'];

    $stmt = $conn->prepare("UPDATE users SET language=? WHERE id=?");
    $stmt->bind_param("si", $language, $_SESSION['user_id']);
    $stmt->execute();

    header("Location: language_settings.php?success=1");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Language Settings</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
body{
    font-family:'Inter',sans-serif;
    background:#f4f6f9;
    padding:40px;
}
.card{
    max-width:420px;
    background:#fff;
    padding:25px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,.12);
}
select,button{
    width:100%;
    padding:12px;
    border-radius:8px;
}
button{
    background:#0d6efd;
    color:white;
    border:none;
    font-weight:600;
    margin-top:10px;
}
</style>
</head>
<body>

<div class="card">
<h2>🌍 <?= $L['language'] ?></h2>

<form method="POST">
<select name="language" required>
    <option value="en">English</option>
    <option value="rw">Kinyarwanda</option>
    <option value="fr">Français</option>
</select>

<button name="save_language"><?= $L['save'] ?></button>
</form>
</div>

</body>
</html>
