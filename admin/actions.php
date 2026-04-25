<?php
require '../config.php'; require '../auth.php';

$id = intval($_GET['id']);
$action = $_GET['action'];

switch($action){
    case 'suspend':
        $conn->query("UPDATE users SET status='suspended' WHERE id=$id");
        break;
    case 'ban':
        $conn->query("UPDATE users SET status='banned' WHERE id=$id");
        break;
    case 'delete':
        $conn->query("DELETE FROM users WHERE id=$id");
        break;
}

$conn->query("INSERT INTO activity_logs (user_id, action, ip_address)
VALUES ($_SESSION[user_id],'$action user $id','$_SERVER[REMOTE_ADDR]')");

header("Location: users.php");
