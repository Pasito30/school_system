<?php
session_start();
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
        exit;
    }
    if ($_SESSION['role'] === 'teacher') {
        header("Location: teacher/dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Light of Rubavu School</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Inter',sans-serif;
    background:url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f') no-repeat center center fixed;
    background-size:cover;
    color:#fff;
}

.overlay{
    background:rgba(0,0,0,.45);
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

.box{
    text-align:center;
    padding:40px;
}

.box h1{
    font-size:36px;
    margin-bottom:10px;
}

.box p{
    font-size:18px;
    opacity:.9;
    margin-bottom:40px;
}

.login-btn{
    background:#0d6efd;
    color:white;
    text-decoration:none;
    padding:14px 30px;
    border-radius:8px;
    font-size:18px;
    font-weight:600;
    transition:.3s;
}

.login-btn:hover{
    background:#0b5ed7;
}

.footer{
    position:absolute;
    bottom:20px;
    width:100%;
    text-align:center;
    font-size:14px;
    opacity:.7;
}
</style>
</head>

<body>

<div class="overlay">
    <div class="box">
        <h1>LIGHT OF RUBAVU SCHOOL</h1>
        <p>School Management System</p>

        <!-- CONNECTED TO LOGIN PAGE -->
        <a href="login.php" class="login-btn">Login to System</a>
    </div>
</div>

<div class="footer">
    &copy; <?= date('Y') ?> Light of Rubavu School
</div>

</body>
</html>
