<?php
include 'header.php';

/* ================= FETCH TEACHERS ================= */
$teachers = $conn->query("
    SELECT 
        u.id AS user_id,
        t.full_name,
        t.gender,
        t.phone,
        t.admission_date,
        u.status
    FROM users u
    JOIN teachers t ON t.user_id = u.id
    WHERE u.role = 'teacher'
    ORDER BY t.full_name
");

/* ================= FETCH ASSIGNMENTS ================= */
$assignments = $conn->query("
    SELECT 
        teachers.full_name,
        classes.class_name,
        timetable.subject
    FROM timetable
    JOIN teachers ON teachers.user_id = timetable.teacher_id
    JOIN classes ON classes.id = timetable.class_id
    ORDER BY teachers.full_name
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Reports</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

/* ================= GLOBAL ================= */
body{
    background:linear-gradient(135deg,#e9f2ff,#ffffff);
    font-family:'Poppins', sans-serif;
    margin:0;
    color:#222;
}

/* ================= HEADER ================= */
.header{
    background:linear-gradient(90deg,#0d6efd,#198754);
    color:white;
    padding:20px 35px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 6px 18px rgba(0,0,0,.25);
}

.header-left{
    display:flex;
    align-items:center;
    gap:15px;
}

.header img{
    width:60px;
    height:auto;
}

.header h2{
    margin:0;
    letter-spacing:5px;
    text-transform:uppercase;
    font-weight:700;
}

/* ================= BUTTONS ================= */
.btn{
    padding:9px 18px;
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
    border:none;
    cursor:pointer;
    transition:all .3s ease;
    box-shadow:0 5px 12px rgba(0,0,0,.2);
}

.btn-exit{
    background:#dc3545;
    color:white;
}
.btn-exit:hover{ background:#bb2d3b; }

.btn-print{
    background:#198754;
    color:white;
}
.btn-print:hover{ background:#157347; }

/* ================= CARDS ================= */
.card{
    background:white;
    margin:30px;
    padding:30px;
    border-radius:18px;
    box-shadow:0 18px 40px rgba(0,0,0,.15);
    border-top:6px solid #b8860b; /* Golden accent */
}

/* ================= TITLES ================= */
.card h3{
    margin-top:0;
    color:#0d6efd;
    letter-spacing:1px;
}

/* ================= TABLE ================= */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    border-radius:12px;
    overflow:hidden;
}

th,td{
    padding:14px;
    border-bottom:1px solid #e0e0e0;
}

th{
    background:#0d6efd;
    color:white;
    text-transform:uppercase;
    font-size:13px;
    letter-spacing:1px;
}

tbody tr:nth-child(even){
    background:#f4f8ff;
}

tbody tr:hover{
    background:#e7f1ff;
}

/* ================= STATUS ================= */
.active{
    color:#198754;
    font-weight:700;
}
.inactive{
    color:#dc3545;
    font-weight:700;
}

/* ================= PRINT MODE ================= */
@media print{
    body{
        background:white;
    }

    .no-print{
        display:none !important;
    }

    .card{
        box-shadow:none;
        border:none;
        margin:0;
    }

    th{
        background:#198754 !important;
        color:white !important;
    }
}
</style>
</head>

<body>

<!-- ================= HEADER ================= -->
<div class="header">
    <div class="header-left">
        <!-- OPTIONAL LOGO -->
        <!-- Replace src with your logo path -->
        <img src="../uploads/logo/logo.png" alt="Logo">

        <h2>Light of Rubavu – Teacher Reports</h2>
    </div>

    <a href="reports.php" class="btn btn-exit no-print">⬅ Reports</a>
</div>

<!-- ================= TEACHER LIST ================= -->
<div class="card">
<h3>👨‍🏫 Teacher List</h3>

<table>
<thead>
<tr>
    <th>#</th>
    <th>Full Name</th>
    <th>Gender</th>
    <th>Phone</th>
    <th>Admission Date</th>
    <th>Status</th>
</tr>
</thead>
<tbody>
<?php $i=1; while ($t = $teachers->fetch_assoc()): ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($t['full_name']) ?></td>
    <td><?= htmlspecialchars($t['gender']) ?></td>
    <td><?= htmlspecialchars($t['phone']) ?></td>
    <td><?= date('d M Y', strtotime($t['admission_date'])) ?></td>
    <td class="<?= $t['status']=='active'?'active':'inactive' ?>">
        <?= ucfirst($t['status']) ?>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<!-- ================= ASSIGNMENTS ================= -->
<div class="card">
<h3>📘 Teacher Assignments</h3>

<table>
<thead>
<tr>
    <th>Teacher</th>
    <th>Class</th>
    <th>Subject</th>
</tr>
</thead>
<tbody>
<?php while ($a = $assignments->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($a['full_name']) ?></td>
    <td><?= htmlspecialchars($a['class_name']) ?></td>
    <td><?= htmlspecialchars($a['subject']) ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<div class="no-print" style="margin-top:20px; text-align:right;">
    <button onclick="window.print()" class="btn btn-print">🖨️ Print Report</button>
</div>
</div>

</body>
</html>
