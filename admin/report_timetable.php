<?php
include 'header.php';

/* ================= FILTER ================= */
$where = "1";

if (!empty($_GET['class_id'])) {
    $cid = (int)$_GET['class_id'];
    $where .= " AND timetable.class_id = $cid";
}

if (!empty($_GET['teacher_id'])) {
    $tid = (int)$_GET['teacher_id'];
    $where .= " AND timetable.teacher_id = $tid";
}

/* ================= FETCH TIMETABLE ================= */
$timetable = $conn->query("
    SELECT 
        timetable.day,
        timetable.start_time,
        timetable.end_time,
        timetable.subject,
        classes.class_name,
        teachers.full_name AS teacher_name
    FROM timetable
    LEFT JOIN classes ON classes.id = timetable.class_id
    LEFT JOIN teachers ON teachers.user_id = timetable.teacher_id
    WHERE $where
    ORDER BY timetable.day, timetable.start_time
");

/* ================= FETCH FILTER DATA ================= */
$classes  = $conn->query("SELECT id, class_name FROM classes ORDER BY class_name");
$teachers = $conn->query("SELECT user_id, full_name FROM teachers ORDER BY full_name");
?>

<!DOCTYPE html>
<html>
<head>
<title>Timetable Reports</title>

<style>
body{
    background:#f4f6f8;
    font-family:Poppins, sans-serif;
}

/* HEADER */
.header{
    background:#0d6efd;
    color:white;
    padding:18px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header h2{
    margin:0;
    letter-spacing:7px;
    text-transform:uppercase;
}

/* BUTTONS */
.btn{
    padding:8px 14px;
    border-radius:6px;
    text-decoration:none;
    font-weight:600;
    border:none;
    cursor:pointer;
}
.btn-exit{ background:#dc3545; color:white; }
.btn-print{ background:#198754; color:white; }

/* CARD */
.card{
    background:white;
    margin:25px;
    padding:25px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,.12);
}

/* FILTER */
.filter-grid{
    display:grid;
    grid-template-columns:1fr 1fr auto;
    gap:15px;
    margin-bottom:20px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:10px;
    border-bottom:1px solid #ddd;
}
th{
    background:#f1f1f1;
}

@media print{
    .no-print{ display:none; }
    body{ background:white; }
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <h2>LIGHT OF RUBAVU – TIMETABLE REPORTS</h2>
    <a href="reports.php" class="btn btn-exit no-print">⬅ Reports</a>
</div>

<!-- FILTER -->
<div class="card no-print">
<form method="GET" class="filter-grid">

    <select name="class_id">
        <option value="">Filter by Class</option>
        <?php while ($c = $classes->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>" <?= ($_GET['class_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                <?= $c['class_name'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <select name="teacher_id">
        <option value="">Filter by Teacher</option>
        <?php while ($t = $teachers->fetch_assoc()): ?>
            <option value="<?= $t['user_id'] ?>" <?= ($_GET['teacher_id'] ?? '') == $t['user_id'] ? 'selected' : '' ?>>
                <?= $t['full_name'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <button class="btn">Apply</button>
</form>
</div>

<!-- TIMETABLE -->
<div class="card">
<h3>📅 Timetable Overview</h3>

<table>
<tr>
    <th>Day</th>
    <th>Time</th>
    <th>Class</th>
    <th>Subject</th>
    <th>Teacher</th>
</tr>

<?php if ($timetable && $timetable->num_rows > 0): ?>
    <?php while ($row = $timetable->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['day']) ?></td>
        <td><?= substr($row['start_time'],0,5) ?> - <?= substr($row['end_time'],0,5) ?></td>
        <td><?= htmlspecialchars($row['class_name']) ?></td>
        <td><?= htmlspecialchars($row['subject']) ?></td>
        <td><?= htmlspecialchars($row['teacher_name']) ?></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="5" style="text-align:center;">No timetable records found</td>
</tr>
<?php endif; ?>
</table>

<div class="no-print" style="margin-top:15px;">
    <button onclick="window.print()" class="btn btn-print">🖨️ Print Timetable</button>
</div>

</div>

</body>
</html>
