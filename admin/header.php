<?php
require '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$lang = 'en';

if(isset($_SESSION['user_id'])){
    $stmt = $conn->prepare("SELECT language FROM users WHERE id=?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $lang = $stmt->get_result()->fetch_assoc()['language'] ?? 'en';
}

$L = require __DIR__ . "/../lang/$lang.php";

/* ================= ADMIN SECURITY ================= */

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: " . BASE_URL . "login.php");
    exit;
}

/* ================= GET CURRENT TERM ================= */

function getCurrentTerm($conn){
    $result = $conn->query("SELECT * FROM terms WHERE is_current=1 LIMIT 1");

    if($result && $result->num_rows > 0){
        return $result->fetch_assoc();
    }

    return null;
}

?>

<!DOCTYPE html>
<html>
<head>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<title>Admin | Dashboard</title>

<style>

body{
margin:0;
font-family:Arial;
background:#f4f6f8;
}

.topbar{
background:#343a40;
color:#fff;
padding:15px;
}

.topbar a{
color:#fff;
float:right;
text-decoration:none;
}

</style>

</head>

<body>

<div class="topbar">
School Management System
<a href="<?= BASE_URL ?>logout.php">Logout</a>
</div>