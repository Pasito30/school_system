<?php
/*************************************************
 * GLOBAL CONFIG FILE
 * SAFE FOR ALL PAGES | XAMPP | PHP 7.4+
 *************************************************/

/* ================= SAFE SESSION START ================= */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ================= BASE URL ================= */
define('BASE_URL', '/school_system/');

/* ================= DATABASE CONNECTION ================= */
$conn = new mysqli("localhost", "root", "", "school_management");

if ($conn->connect_error) {
    die("Database connection failed.");
}

/* ================= UTF-8 SAFETY ================= */
$conn->set_charset("utf8mb4");
