<?php
include 'header.php';

/* ================= ADD CLASS ================= */
if (isset($_POST['add_class'])) {
    $class_name = trim($_POST['class_name']);
    if ($class_name != '') {
        $stmt = $conn->prepare("INSERT INTO classes (class_name) VALUES (?)");
        $stmt->bind_param("s", $class_name);
        $stmt->execute();
    }
}

/* ================= DELETE CLASS (ONLY IF EMPTY) ================= */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $check = $conn->prepare("SELECT id FROM students WHERE class_id=?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows == 0) {
        $stmt = $conn->prepare("DELETE FROM classes WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

/* ================= FETCH CLASSES ================= */
$classes = $conn->query("SELECT * FROM classes ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>LIGHT OF RUBAVU</title>

<!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
/* 🌍 FULL ONLINE BACKGROUND */
body{
    margin:0;
    font-family:'Poppins', sans-serif;
    background: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f')
    no-repeat center center fixed;
    background-size: cover;
    color:#fff;
}

/* DARK GLASS EFFECT */
.overlay{
    min-height:100vh;
    background:rgba(0,0,0,0.65);
    padding:40px 20px;
}

/* CONTAINER */
.container{
    max-width:1100px;
    margin:auto;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}
.header h2{
    margin:0;
    font-weight:600;
}
.exit{
    background:#dc3545;
    padding:10px 18px;
    color:white;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
}

/* CARD */
.card{
    background:rgba(255,255,255,0.12);
    border-radius:12px;
    padding:20px;
    margin-bottom:25px;
    backdrop-filter: blur(8px);
}

/* FORM */
select, button{
    width:100%;
    padding:12px;
    border-radius:8px;
    border:none;
    font-size:15px;
}
select{
    color:#000;
}
button{
    background:#0d6efd;
    color:white;
    font-weight:600;
    cursor:pointer;
}
button:hover{
    background:#084298;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}
th, td{
    padding:14px;
    text-align:left;
}
th{
    background:rgba(0,0,0,0.6);
}
tr{
    background:rgba(255,255,255,0.08);
}
tr:hover{
    background:rgba(255,255,255,0.18);
}

/* BUTTONS */
.actions{
    display:flex;
    gap:10px;
}
.btn{
    padding:8px 14px;
    border-radius:6px;
    color:white;
    text-decoration:none;
    font-size:14px;
    font-weight:500;
}
.view{ background:#198754; }
.delete{ background:#dc3545; }
</style>
</head>

<body>

<div class="overlay">
<div class="container">

<!-- HEADER -->
<div class="header">
    <h2>📚 LIGT OF RUBAVU</h2>
    <a href="dashboard.php" class="exit">🏠 Dashboard</a>
</div>

<!-- ADD CLASS -->
<div class="card" style="max-width:420px;">
    <h3>➕ Add New Class</h3>
    <form method="POST">
        <select name="class_name" required>
            <option value="">Select Class</option>
            <option value="Lower Class">Lower Class</option>
            <option value="Middle Class">Middle Class</option>
            <option value="Top Class">Top Class</option>
        </select>
        <br><br>
        <button name="add_class">Save Class</button>
    </form>
</div>

<!-- CLASS LIST -->
<div class="card">
    <h3>📖 Available Classes</h3>

    <table>
        <tr>
            <th>#</th>
            <th>Class Name</th>
            <th>Actions</th>
        </tr>

        <?php $i=1; while($c = $classes->fetch_assoc()): ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($c['class_name']) ?></td>
            <td>
                <div class="actions">
                    <a class="btn view" href="class_view.php?id=<?= $c['id'] ?>">👨‍🎓 Students</a>
                    <a class="btn delete"
                       href="?delete=<?= $c['id'] ?>"
                       onclick="return confirm('Delete this class?')">
                       🗑 Delete
                    </a>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</div>
</div>

</body>
</html>
