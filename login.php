<?php
/*************************************************
 * CLEAN & PRO MAX LOGIN PAGE
 * PHP 7.4+ | XAMPP SAFE | NO WARNINGS
 *************************************************/

ob_start();
require_once 'config.php';

/* ================= SAFE DEFAULT ================= */
$error = "";
$email_value = "";

/* ================= LOGIN PROCESS ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $email_value = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

    if ($email !== '' && $password !== '') {

        $sql = "SELECT id, password, role, status FROM users WHERE email = ? LIMIT 1";
        $stmt = $conn->prepare($sql);

        if ($stmt) {

            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->bind_result($id, $db_password, $role, $status);

            if ($stmt->fetch()) {

                if ($status !== 'active') {
                    $error = "Account is inactive. Contact administrator.";
                }
                elseif (!empty($db_password) && password_verify($password, $db_password)) {

                    $_SESSION['user_id'] = (int)$id;
                    $_SESSION['role']    = $role;

                    if ($role === 'admin') {
                        header("Location: admin/dashboard.php");
                    } else {
                        header("Location: teacher/dashboard.php");
                    }
                    exit;

                } else {
                    $error = "Invalid email or password.";
                }

            } else {
                $error = "Invalid email or password.";
            }

            $stmt->close();

        } else {
            $error = "System error. Try again later.";
        }

    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>LIGHT OF RUBAVU ECDE SCHOOL | Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;font-family:'Poppins',sans-serif}

body{
margin:0;
min-height:100vh;
background:
linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.65)),
url('https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80')
no-repeat center/cover;
display:flex;
align-items:center;
justify-content:center;
}

.login-box{
width:430px;
padding:40px;
border-radius:14px;
background:rgba(255,255,255,.15);
backdrop-filter:blur(14px);
box-shadow:0 25px 45px rgba(0,0,0,.45);
color:#fff;
text-align:center;
animation:fadeIn .8s ease;
}

@keyframes fadeIn{
from{opacity:0;transform:translateY(25px)}
to{opacity:1;transform:translateY(0)}
}

.school-title{
font-size:21px;
font-weight:600;
margin-bottom:25px;
letter-spacing:1px;
}

.error{
background:rgba(255,0,0,.18);
color:#ffe3e3;
padding:10px;
border-radius:6px;
margin-bottom:15px;
font-size:14px;
}

input{
width:100%;
padding:14px;
margin-bottom:15px;
border-radius:6px;
border:none;
outline:none;
font-size:15px;
}

.options{
display:flex;
justify-content:space-between;
align-items:center;
font-size:13px;
margin-bottom:15px;
}

.options label{
cursor:pointer;
}

.options a{
color:#00c6ff;
text-decoration:none;
}

button{
width:100%;
padding:14px;
border-radius:6px;
border:none;
background:linear-gradient(135deg,#007bff,#00c6ff);
color:#fff;
font-size:16px;
cursor:pointer;
}

button:hover{
box-shadow:0 8px 25px rgba(0,123,255,.5);
}

.create-account{
margin-top:18px;
font-size:14px;
}

.create-account a{
color:#00c6ff;
text-decoration:none;
font-weight:500;
}

.footer-text{
margin-top:18px;
font-size:12px;
opacity:.85;
}
</style>
</head>

<body>

<div class="login-box">

<div class="school-title">
LIGHT OF RUBAVU ECDE SCHOOL
</div>

<?php if ($error !== ''): ?>
    <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<form method="POST" novalidate>

    <input type="email" name="email" placeholder="Email address"
           value="<?= $email_value ?>" required>

    <input type="password" name="password" placeholder="Password" required>

    <div class="options">
        <label>
            <input type="checkbox" name="remember"> Remember me
        </label>
        <a href="forgot_password.php">Forgot password?</a>
    </div>

    <button type="submit">Login</button>
</form>

<div class="create-account">
    Don’t have an account?
    <a href="register.php">Create Account</a>
</div>

<div class="footer-text">
© <?= date('Y') ?> LIGHT OF RUBAVU ECDE SCHOOL
</div>

</div>

</body>
</html>
<?php ob_end_flush(); ?>
