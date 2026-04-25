<?php
include 'header.php';
include 'sidebar.php';

/* ===== DASHBOARD STATS ===== */
$total_students = $conn->query("SELECT COUNT(*) total FROM students")->fetch_assoc()['total'];
$total_teachers = $conn->query("SELECT COUNT(*) total FROM users WHERE role='teacher'")->fetch_assoc()['total'];
$total_classes  = $conn->query("SELECT COUNT(*) total FROM classes")->fetch_assoc()['total'];
$active_users   = $conn->query("SELECT COUNT(*) total FROM users WHERE status='active'")->fetch_assoc()['total'];
?>

<style>
body{
    background:url('https://images.unsplash.com/photo-1588072432836-e10032774350')
    no-repeat center center fixed;
    background-size:cover;
}

.dashboard{
    padding:20px;
}

.welcome-box{
    background:rgba(255,255,255,0.95);
    padding:25px;
    border-radius:12px;
    margin-bottom:25px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.card{
    background:rgba(255,255,255,0.97);
    padding:20px;
    border-radius:12px;
    box-shadow:0 6px 15px rgba(0,0,0,.12);
    display:flex;
    align-items:center;
    gap:15px;
}

.card i{
    font-size:35px;
    color:#007bff;
}

.card h3{
    margin:0;
    font-size:22px;
}

.card p{
    margin:0;
    color:#555;
}

.quick-actions{
    margin-top:30px;
    background:rgba(255,255,255,0.97);
    padding:20px;
    border-radius:12px;
    box-shadow:0 6px 15px rgba(0,0,0,.12);
}

.quick-actions a{
    display:inline-block;
    margin:10px 10px 0 0;
    padding:10px 16px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

.quick-actions a:hover{
    background:#007bff;
}
</style>

<div class="content dashboard">

    <!-- WELCOME -->
    <div class="welcome-box">
        <h2>👋 Welcome, Admin</h2>
        <p>Manage teachers, students, classes, timetable,students promotion, finance and reports from one powerful dashboard.</p>
    </div>

    <!-- STAT CARDS -->
    <div class="cards">
        <div class="card">
            <i>🎓</i>
            <div>
                <h3><?= $total_students ?></h3>
                <p>Total Students</p>
            </div>
        </div>

        <div class="card">
            <i>👩‍🏫</i>
            <div>
                <h3><?= $total_teachers ?></h3>
                <p>Total Teachers</p>
            </div>
        </div>

        <div class="card">
            <i>🏫</i>
            <div>
                <h3><?= $total_classes ?></h3>
                <p>Classes</p>
            </div>
        </div>

        <div class="card">
            <i>✅</i>
            <div>
                <h3><?= $active_users ?></h3>
                <p>Active Users</p>
            </div>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="quick-actions">
        <h3>⚡ Quick Actions</h3>
        <a href="teachers.php">Manage Teachers</a>
        <a href="students.php">Manage Students</a>
        <a href="classes.php">Manage Classes</a>
        <a href="timetable.php">Timetable</a>
        <a href="reports.php">Reports</a>
        <a href="promote_students.php">🚀 Promote Students</a>
        <a href="promotions.php">Promotions & Graduation</a>

        <a href="settings.php">System Settings</a>
    </div>

</div>

</body>
</html>
