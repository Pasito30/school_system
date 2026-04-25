<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ================= BASE URL ================= */
define('BASE_URL', '/school_system/');

/* ================= DETECT LOCAL ================= */
$host_name = $_SERVER['HTTP_HOST'];

$isLocal = (
    $host_name === 'localhost' ||
    $host_name === '127.0.0.1'
);

/* ================= DATABASE ================= */
if ($isLocal) {

    // 🔵 XAMPP SETTINGS
    $host = "localhost";   // use localhost (more stable for XAMPP)
    $user = "root";
    $password = "";
    $database = "school_management";
    $port = 3306; // change to 3307 if you edited my.ini

} else {

    // 🟢 INFINITYFREE
    $host = "sqlXXX.infinityfree.com";
    $user = "if0_XXXXXXX";
    $password = "YOUR_PASSWORD";
    $database = "if0_XXXXXXX_dbname";
    $port = 3306;
}

/* ================= CONNECT ================= */
$conn = new mysqli($host, $user, $password, $database, $port);

/* ================= ERROR ================= */
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>