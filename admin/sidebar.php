<style>
.sidebar {
    width:220px;
    background:#212529;
    position:fixed;
    top:50px;
    height:100%;
}
.sidebar a {
    display:flex;
    align-items:center;
    gap:10px;
    color:#ddd;
    padding:12px;
    text-decoration:none;
    font-size:15px;
}
.sidebar a i {
    width:20px;
    text-align:center;
}
.sidebar a:hover {
    background:#007bff;
    color:white;
}
.content {
    margin-left:240px;
    padding:20px;
}
</style>

<div class="sidebar">
    <a href="dashboard.php">
        <i class="fa-solid fa-gauge"></i> Dashboard
    </a>

    <a href="teachers.php">
        <i class="fa-solid fa-chalkboard-user"></i> Teachers
    </a>

    <a href="students.php">
        <i class="fa-solid fa-user-graduate"></i> Students
    </a>

    <a href="classes.php">
        <i class="fa-solid fa-layer-group"></i> Classes
    </a>

    <a href="timetable.php">
        <i class="fa-solid fa-calendar-days"></i> Timetable
    </a>

    <a href="finance.php">
        <i class="fa-solid fa-money-bill-wave"></i> Finance
    </a>

    <a href="reports.php">
        <i class="fa-solid fa-chart-line"></i> Reports
    </a>

    <hr style="border:0;border-top:1px solid #444;">

    <a href="settings.php">
        <i class="fa-solid fa-gear"></i> Settings
    </a>
</div>
