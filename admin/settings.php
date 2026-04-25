<?php require '../config.php'; 
    require '../auth.php'; 
?>
<!DOCTYPE html>
<html>
<head>
<title>System Settings</title>
<style>
/* Basic Reset */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Poppins', Arial, sans-serif;
}

/* Body */
body {
    background: #f4f7fa;
    color: #333;
    line-height: 1.6;
}

/* Wrapper / Container */
.wrapper {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

/* Page Title */
h1 {
    text-align: center;
    font-size: 36px;
    color: #0d6efd; /* blue */
    margin-bottom: 30px;
    letter-spacing: 2px;
}

/* Cards */
.card {
    background: #fff;
    padding: 25px;
    margin: 15px 0;
     margin-top: 40px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.12);
}

/* Links inside cards */
a {
    display: block;
    padding: 12px 15px;
    margin: 5px 0;
    background: #e8f0fe; /* light blue */
    color: #0d6efd; /* blue text */
    text-decoration: none;
    border-radius: 8px;
    transition: background 0.3s, transform 0.2s;
}

a:hover {
    background: #4CAF50; /* green hover */
    color: #fff;
    transform: translateX(5px);
}

/* Exit button */
.exit {
    position: fixed;
    top: 20px;
    right: 25px;
    background: #ffc107; /* yellow */
    padding: 10px 24px;
    border-radius: 30px;
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    transition: background 0.3s, transform 0.2s;
}

.exit:hover {
    background: #e0a800;
    transform: scale(1.05);
}

/* Grid for arranging cards neatly */
.card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    h1 {
        font-size: 28px;
        letter-spacing: 1px;
    }
}
</style>
</style>
</head>
<a href="dashboard.php" class="exit">Exit</a>

<body>

<h2>⚙️ System Settings</h2>

<div class="card">
<a href="users.php">👥 Manage Users</a>
<a href="activity_logs.php">📊 Activity Logs</a>
</div>

</body>
</html>
