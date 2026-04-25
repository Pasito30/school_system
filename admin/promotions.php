<?php
session_start();
require_once '../config.php';

/* SECURITY */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$msg = '';
$error = '';

/* GET CLASS BY RANK */
function getClassByRank($conn, $rank) {
    $stmt = $conn->prepare("SELECT id FROM classes WHERE rank=? LIMIT 1");
    $stmt->bind_param("i", $rank);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['id'] ?? null;
}

$lower  = getClassByRank($conn, 1);
$middle = getClassByRank($conn, 2);
$top    = getClassByRank($conn, 3);

/* PROMOTE ALL */
if (isset($_POST['promote_all'])) {

    if (!$lower || !$middle || !$top) {
        $error = "Classes not properly configured.";
    } else {

        $conn->begin_transaction();
        try {
            // Lower → Middle
            $stmt1 = $conn->prepare("UPDATE students SET class_id=? WHERE class_id=?");
            $stmt1->bind_param("ii", $middle, $lower);
            $stmt1->execute();

            // Middle → Top
            $stmt2 = $conn->prepare("UPDATE students SET class_id=? WHERE class_id=?");
            $stmt2->bind_param("ii", $top, $middle);
            $stmt2->execute();

            $conn->commit();
            $msg = "All students promoted successfully.";

        } catch (Exception $e) {
            $conn->rollback();
            $error = "Promotion failed.";
        }
    }
}

/* GRADUATE TOP CLASS */
if (isset($_POST['graduate_top'])) {

    if (!$top) {
        $error = "Top class not found.";
    } else {

        $conn->begin_transaction();
        try {
            $students = $conn->query("
                SELECT id, full_name, gender FROM students WHERE class_id=$top
            ");

            while ($s = $students->fetch_assoc()) {
                $stmt = $conn->prepare("
                    INSERT INTO graduates (student_id, full_name, gender)
                    VALUES (?, ?, ?)
                ");
                $stmt->bind_param("iss", $s['id'], $s['full_name'], $s['gender']);
                $stmt->execute();
            }

            $conn->query("DELETE FROM students WHERE class_id=$top");

            $conn->commit();
            $msg = "Top Class students graduated successfully.";

        } catch (Exception $e) {
            $conn->rollback();
            $error = "Graduation failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Promotions & Graduation</title>
<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    padding:40px;
}
.card{
    max-width:600px;
    margin:auto;
    background:#fff;
    padding:30px;
    border-radius:10px;
}
h2{text-align:center}
button{
    width:100%;
    padding:14px;
    margin-top:15px;
    border:none;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
}
.promote{background:#0d6efd;color:#fff}
.graduate{background:#28a745;color:#fff}
.success{background:#d4edda;color:#155724;padding:10px;margin-bottom:15px}
.error{background:#f8d7da;color:#721c24;padding:10px;margin-bottom:15px}
.exit{
    position:fixed;
    top:20px;
    right:25px;
    background:#ff9800;
    padding:10px 24px;
    border-radius:30px;
    color:#fff;
    text-decoration:none;
    font-weight:600;
}

</style>
</head>
<a href="dashboard.php" class="exit">Exit</a>

<body>

<div class="card">
<h2>Student Promotions</h2>

<?php if($msg): ?><div class="success"><?= $msg ?></div><?php endif; ?>
<?php if($error): ?><div class="error"><?= $error ?></div><?php endif; ?>

<form method="POST">
    <button name="promote_all" class="promote"
        onclick="return confirm('Promote all students to next classes?')">
        🚀 Promote ALL Classes
    </button>

    <button name="graduate_top" class="graduate"
        onclick="return confirm('Graduate ALL Top Class students?')">
        🎓 Graduate Top Class
    </button>
</form>

</div>
</body>
</html>
