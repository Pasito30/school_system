<?php
require 'config.php';

$error = "";
$success = "";

/* CHECK IF ADMIN EXISTS */
$adminCheck = $conn->query("SELECT id FROM users WHERE role='admin'");
$adminExists = ($adminCheck->num_rows > 0);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } else {

        /* ROLE LOGIC */
        $role = $adminExists ? 'teacher' : 'admin';

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (email, password, role) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $email, $hashed, $role);

        if ($stmt->execute()) {
            $success = $role == 'admin'
                ? "Admin account created. You can login now."
                : "Teacher account created. Wait for admin approval.";
        } else {
            $error = "Email already exists";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body {
            background:#eef2f5;
            font-family: Arial;
        }
        .box {
            width:360px;
            margin:100px auto;
            padding:20px;
            background:#fff;
            box-shadow:0 0 10px rgba(0,0,0,.1);
        }
        input, button {
            width:100%;
            padding:10px;
            margin:10px 0;
        }
        button {
            background:#28a745;
            color:#fff;
            border:none;
        }
        .error { color:red; }
        .success { color:green; }
    </style>
</head>
<body>

<div class="box">
    <h2>Create Account</h2>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>

    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>
