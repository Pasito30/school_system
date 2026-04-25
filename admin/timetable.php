<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'header.php';

/* ================= ADD TIMETABLE ================= */
if (isset($_POST['add_timetable'])) {

    $class   = intval($_POST['class_id']);
    $teacher = intval($_POST['teacher_id']);
    $subject = trim($_POST['subject']);
    $day     = $_POST['day'];
    $start   = $_POST['start_time'];
    $end     = $_POST['end_time'];

    // Prevent duplicate slot
    $check = $conn->prepare("
        SELECT id FROM timetable
        WHERE class_id=? AND day=? AND start_time=?
    ");
    $check->bind_param("iss", $class, $day, $start);
    $check->execute();
    $check->store_result();

    if ($check->num_rows == 0) {
        $stmt = $conn->prepare("
INSERT INTO timetable
(class_id, teacher, subject, day, start_time, end_time)
VALUES (?,?,?,?,?,?)
        ");
$stmt->bind_param("isssss", $class, $teacher, $subject, $day, $start, $end);
        $stmt->execute();
    }
}

/* ================= FILTER ================= */
$where = "1";
if (!empty($_GET['class'])) {
    $cid = intval($_GET['class']);
    $where .= " AND timetable.class_id=$cid";
}

/* ================= FETCH DATA SAFELY ================= */
$timetables = $conn->query("
SELECT timetable.*, classes.class_name
FROM timetable
LEFT JOIN classes ON classes.id = timetable.class_id
    WHERE $where
    ORDER BY FIELD(day,'Monday','Tuesday','Wednesday','Thursday','Friday'),
             start_time
");

if (!$timetables) die("Query Error: ".$conn->error);

$classes = $conn->query("SELECT * FROM classes");
$teachers = $conn->query("
    SELECT users.id, teachers.full_name
    FROM users
    JOIN teachers ON teachers.user_id = users.id
    WHERE users.role='teacher'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>LIGHT OF RUBAVU | Timetable</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{ box-sizing:border-box; font-family:Poppins,sans-serif; }

body{
    margin:0;
    min-height:100vh;
    background:
        linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.65)),
        url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1800&q=80')
        no-repeat center center fixed;
    background-size:cover;
    color:#fff;
}

/* HEADER */
.top-bar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:25px;
}

.brand{
    display:flex;
    align-items:center;
    gap:15px;
    color:white;
}

.brand img{
    height:65px;
}

.brand h1{
    margin:0;
    letter-spacing:6px;
    font-size:28px;
}

.exit-btn{
    background:#dc3545;
    color:white;
    border:none;
    padding:10px 18px;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
}
.exit-btn:hover{ opacity:.9; }

/* CARD */
.card{
    background:rgba(255,255,255,0.96);
    border-radius:14px;
    padding:25px;
    max-width:1200px;
    margin:auto;
    box-shadow:0 15px 40px rgba(0,0,0,.4);
}

h3{
    margin-top:0;
}

/* FORM */
.form-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:14px;
}

input,select{
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
}

.btn{
    background:#0d6efd;
    color:white;
    border:none;
    padding:10px 16px;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
}

.btn:hover{ opacity:.9; }

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th,td{
    padding:12px;
    border-bottom:1px solid #ddd;
}

th{
    background:#f2f2f2;
    text-align:left;
}

.filter{
    margin-top:25px;
}
.stretch-title{
    text-align:center;
    letter-spacing:12px;
    font-size:36px;
    font-weight:800;
    color:#fff;
    text-transform:uppercase;
}

</style>
</head>

<body>

<!-- ===== TOP HEADER ===== -->
<div class="top-bar">
    <div class="brand">
        <img src="../uploads/logo/logo.png" alt="Logo">
        <h1 class="stretch-title">LIGHT OF RUBAVU</h1>

    </div>

    <form action="logout.php" method="POST">
        <a href="dashboard.php" class="exit-btn">🚪 Exit</a>

    </form>
</div>

<!-- ===== MAIN CARD ===== -->
<div class="card">

<!-- ADD TIMETABLE -->
<h3>📘 Add Class Timetable Slot</h3>

<form method="POST">
<div class="form-grid">

<select name="class_id" required>
    <option value="">Select Class</option>
    <?php while($c = $classes->fetch_assoc()): ?>
        <option value="<?= $c['id'] ?>"><?= $c['class_name'] ?></option>
    <?php endwhile; ?>
</select>

<select name="teacher" required>
    <option value="">Select Teacher</option>
    <?php while($t = $teachers->fetch_assoc()): ?>
        <option value="<?= $t['id'] ?>"><?= $t['full_name'] ?></option>
    <?php endwhile; ?>
</select>

<input name="subject" placeholder="Subject" required>

<select name="day" required>
    <option>Monday</option>
    <option>Tuesday</option>
    <option>Wednesday</option>
    <option>Thursday</option>
    <option>Friday</option>
</select>

<input type="time" name="start_time" required>
<input type="time" name="end_time" required>

</div>

<br>
<button class="btn" name="add_timetable">Save Timetable Slot</button>
</form>

<hr>

<!-- FILTER -->
<form class="filter">
<select name="class">
    <option value="">Filter by Class</option>
    <?php
    $classes2 = $conn->query("SELECT * FROM classes");
    while($c = $classes2->fetch_assoc()):
    ?>
        <option value="<?= $c['id'] ?>" <?= ($_GET['class']??'')==$c['id']?'selected':'' ?>>
            <?= $c['class_name'] ?>
        </option>
    <?php endwhile; ?>
</select>
<button class="btn">Filter</button>
</form>

<!-- VIEW TABLE -->
<table>
<tr>
    <th>Class</th>
    <th>Day</th>
    <th>Time</th>
    <th>Subject</th>
    <th>Teacher</th>
</tr>

<?php if ($timetables->num_rows > 0): ?>
<?php while($row = $timetables->fetch_assoc()): ?>
<tr>
    <td><?= $row['class_name'] ?></td>
    <td><?= $row['day'] ?></td>
    <td><?= substr($row['start_time'],0,5) ?> - <?= substr($row['end_time'],0,5) ?></td>
    <td><?= $row['subject'] ?></td>
<td><?= $row['teacher'] ?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="5">No timetable records found</td></tr>
<?php endif; ?>
</table>

</div>

</body>
</html>
