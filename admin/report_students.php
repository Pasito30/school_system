<?php
require '../config.php';
require '../auth.php';

/* ===== FETCH CLASSES FOR FILTER ===== */
$classes = $conn->query("SELECT id, class_name FROM classes ORDER BY class_name");

/* ===== FILTER ===== */
$class_id = $_GET['class_id'] ?? '';

$where = '';
if ($class_id !== '') {
    $class_id = (int)$class_id;
    $where = "WHERE s.class_id = $class_id";
}

/* ===== FETCH STUDENTS ===== */
$sql = "
    SELECT 
        s.id,
        s.full_name,
        s.gender,
        s.dob,
        s.parent_name,
        s.parent_phone,
        s.photo,
        s.created_at,
        c.class_name
    FROM students s
    LEFT JOIN classes c ON c.id = s.class_id
    $where
    ORDER BY c.class_name, s.full_name
";

$students = $conn->query($sql);
if (!$students) {
    die("SQL Error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Reports</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
/* ===== SCREEN STYLE (UNCHANGED BACKGROUND) ===== */
*{
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    margin:0;
    min-height:100vh;
    background:
        linear-gradient(rgba(0,0,0,.78), rgba(0,0,0,.78)),
        url('https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=1920&q=80')
        no-repeat center center fixed;
    background-size:cover;
    color:#fff;
}

.wrapper{
    max-width:1400px;
    margin:40px auto;
    padding:30px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.header h2{
    margin:0;
    font-size:32px;
    font-weight:700;
    letter-spacing:6px;
    text-transform:uppercase;
}

.exit{
    padding:12px 30px;
    background:#dc3545;
    border-radius:30px;
    color:#fff;
    text-decoration:none;
    font-weight:600;
}

.card{
    background:rgba(255,255,255,.12);
    backdrop-filter:blur(16px);
    padding:28px;
    border-radius:22px;
}

/* FILTER */
.filter{
    display:flex;
    gap:15px;
    margin-bottom:20px;
}

select, button{
    padding:10px 15px;
    border-radius:10px;
    border:none;
}

button{
    background:#0d6efd;
    color:#fff;
    font-weight:600;
    cursor:pointer;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    padding:12px;
    text-align:center;
}

th{
    border-bottom:2px solid rgba(255,255,255,.4);
    font-size:13px;
}

tr{
    border-bottom:1px solid rgba(255,255,255,.15);
}

.photo{
    width:42px;
    height:42px;
    border-radius:50%;
    object-fit:cover;
}

/* ACTION BUTTONS */
.actions{
    display:flex;
    gap:6px;
    justify-content:center;
}

.action-btn{
    padding:6px 10px;
    border-radius:6px;
    font-size:11px;
    color:#fff;
    text-decoration:none;
    font-weight:600;
}

.view{background:#198754;}
.edit{background:#ffc107;color:#000;}
.delete{background:#dc3545;}

/* ===== PRINT STYLES ===== */
@media print {

    body{
        background:#fff !important;
        color:#000 !important;
    }

    .exit,
    .filter,
    .actions,
    button{
        display:none !important;
    }

    .card{
        background:#fff !important;
        box-shadow:none !important;
        padding:0;
    }

    .wrapper{
        margin:0;
        padding:0;
    }

    /* PRINT HEADER */
    .print-header{
        display:flex !important;
        align-items:center;
        gap:20px;
        margin-bottom:20px;
    }

    .print-header img{
        height:80px;
    }

    .print-header h2{
        margin:0;
        font-size:22px;
        letter-spacing:2px;
    }

    table{
        font-size:12px;
    }

    th{
        background:#f1f1f1 !important;
        color:#000 !important;
    }

    tr, td, th{
        border:1px solid #000 !important;
    }

}
</style>
</head>

<body>

<a href="reports.php" class="exit">Exit</a>

<div class="wrapper">

<!-- PRINT HEADER (ONLY SHOWS WHEN PRINTING) -->
<div class="print-header" style="display:none;">
    <img src="../uploads/logo/logo.png" alt="School Logo">
    <div>
        <h2>STUDENT REPORT</h2>
        <p><?= date('d M Y') ?></p>
    </div>
</div>

<div class="header">
    <h2>👨‍🎓 Student Reports</h2>
</div>

<div class="card">

<form method="GET" class="filter">
    <select name="class_id">
        <option value="">All Classes</option>
        <?php while($c = $classes->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>" <?= ($class_id == $c['id'])?'selected':'' ?>>
                <?= htmlspecialchars($c['class_name']) ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Filter</button>
</form>

<table>
<tr>
    <th>#</th>
    <th>Name</th>
    <th>Gender</th>
    <th>Class</th>
    <th>DOB</th>
    <th>Admission</th>
    <th>Parent</th>
    <th>Phone</th>
</tr>

<?php $i=1; while($s=$students->fetch_assoc()): ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($s['full_name']) ?></td>
    <td><?= htmlspecialchars($s['gender']) ?></td>
    <td><?= htmlspecialchars($s['class_name']) ?></td>
    <td><?= $s['dob'] ? date('d M Y',strtotime($s['dob'])) : '-' ?></td>
    <td><?= date('d M Y',strtotime($s['created_at'])) ?></td>
    <td><?= htmlspecialchars($s['parent_name']) ?></td>
    <td><?= htmlspecialchars($s['parent_phone']) ?></td>
</tr>
<?php endwhile; ?>

</table>

</div>
</div>

</body>
</html>
