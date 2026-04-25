<?php
session_start();
include '../config.php'; // DB connection

// Check teacher login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: ../login.php');
    exit;
}

$teacher_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    echo "Class ID missing.";
    exit;
}

$class_id = (int)$_GET['id'];

// Fetch class info
$stmt = $conn->prepare("
    SELECT classes.class_name
    FROM classes
    JOIN teachers ON teachers.class_id = classes.id
    WHERE classes.id=? AND teachers.user_id=?
");
$stmt->bind_param("ii", $class_id, $teacher_id);
$stmt->execute();
$class_result = $stmt->get_result();

if ($class_result->num_rows === 0) {
    echo "You are not assigned to this class or class does not exist.";
    exit;
}

$class = $class_result->fetch_assoc();

// Fetch students in class
$search = $_GET['search'] ?? '';
$search_param = "%$search%";

$stmt = $conn->prepare("
    SELECT *
    FROM students
    WHERE class_id=? AND full_name LIKE ?
    ORDER BY full_name
");
$stmt->bind_param("is", $class_id, $search_param);
$stmt->execute();
$students = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title><?= htmlspecialchars($class['class_name']) ?> | Light of Rubavu School</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
/* ===== Body & Wrapper ===== */
body{
    font-family:'Inter',sans-serif;
    background: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f') no-repeat center center fixed;
    background-size:cover;
    margin:0;
    color:#fff;
}

.wrapper{
    max-width:1200px;
    margin:auto;
    padding:40px 30px;
    box-sizing:border-box;
}

/* ===== Header ===== */
.header{
    display:flex;
    justify-content:space-between; /* logo+title left, print button right */
    align-items:center;
    flex-wrap:wrap;
    margin-bottom:30px;
}

.header-left{
    display:flex;
    align-items:center;
    gap:15px;
}
.header-left img{
    height:60px;
}
.header-left h1{
    margin:0;
    font-size:28px;
}

/* ===== Print Button ===== */
.print-btn{
    background:#198754;
    color:white;
    border:none;
    border-radius:6px;
    padding:10px 16px;
    font-weight:600;
    cursor:pointer;
    white-space:nowrap;
}

@media (max-width:600px){
    .header{
        flex-direction:column;
        align-items:flex-start;
        gap:10px;
    }
    .print-btn{
        margin-top:10px;
        float:none;
    }
}

/* ===== Exit Button ===== */
.exit{
    position:fixed;
    top:20px;
    right:30px;
    background:#dc3545;
    color:white;
    padding:10px 16px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    z-index:1000;
}

/* ===== Cards / Containers ===== */
.card{
    background:rgba(0,0,0,.65);
    padding:25px;
    border-radius:16px;
    margin-bottom:30px;
    box-sizing:border-box;
}

form{
    margin-bottom:20px;
}

input[type="text"],
input[type="email"],
input[type="date"],
select{
    padding:10px;
    border-radius:6px;
    border:none;
    width:100%;
    box-sizing:border-box;
    margin-bottom:10px;
}

/* ===== Buttons ===== */
button{
    padding:10px 16px;
    border:none;
    border-radius:6px;
    background:#0d6efd;
    color:white;
    cursor:pointer;
    font-weight:600;
    margin-top:10px;
}

/* ===== Table Styling ===== */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th, td{
    padding:12px 10px;
    text-align:left;
    vertical-align:middle;
}

th{
    border-bottom:2px solid rgba(255,255,255,.3);
    font-weight:600;
}

tr{
    border-bottom:1px solid rgba(255,255,255,.15);
}

tr:hover{
    background:rgba(255,255,255,.08);
}

/* ===== Teacher Photo ===== */
.photo{
    width:45px;
    height:45px;
    border-radius:50%;
    object-fit:cover;
}

/* ===== Status Badges ===== */
.badge{
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
    color:white;
    display:inline-block;
}
.active{background:#28a745;}
.inactive{background:#dc3545;}

/* ===== Action Buttons ===== */
.action{
    display:flex;
    gap:8px;
    flex-wrap:wrap;
}
.action a{
    color:white;
    text-decoration:none;
    padding:6px 12px;
    border-radius:6px;
    background:#6c757d;
    font-size:13px;
}

/* ===== Print Styles ===== */
@media print {
    body{
        background:none;
        color:#000;
    }
    .card{
        background:none;
        box-shadow:none;
        border-radius:0;
        color:#000;
    }
    .print-btn, .exit{
        display:none;
    }
    table th, table td{
        border:1px solid #000;
        color:#000;
    }
}
</style>
<script>
function printTable() {
    var printContents = document.getElementById('students-table').outerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
}
</script>
</head>
<body>

<a href="dashboard.php" class="exit">EXIT</a>

<div class="wrapper">
<div class="header">
    <div class="header-left">
        <img src="../uploads/logo/logo.png" alt="School Logo">
        <h1>LIGHT OF RUBAVU SCHOOL</h1>
    </div>
    <button class="print-btn" onclick="printTable()">🖨 Print</button>
</div>

<div class="card">
<form method="GET">
<input type="hidden" name="id" value="<?= $class_id ?>">
<input type="text" name="search" placeholder="Search student..." value="<?= htmlspecialchars($search) ?>">
<button>Search</button>
</form>

<table id="students-table">
<tr>
<th>#</th>
<th>Full Name</th>
<th>Gender</th>
<th>Parent Name</th>
<th>Phone</th>
</tr>

<?php if ($students->num_rows === 0): ?>
<tr>
<td colspan="5" style="text-align:center;">No students found.</td>
</tr>
<?php else: ?>
<?php $i=1; while($s = $students->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($s['full_name']) ?></td>
<td><?= htmlspecialchars($s['gender']) ?></td>
<td><?= htmlspecialchars($s['parent_name']) ?></td>
<td><?= htmlspecialchars($s['parent_phone']) ?></td>
</tr>
<?php endwhile; ?>
<?php endif; ?>
</table>
</div>
</div>

</body>
</html>
