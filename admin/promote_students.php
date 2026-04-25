<?php
session_start();
require_once '../config.php';

/* ==========================
   SECURITY CHECK
========================== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$msg = '';
$error = '';

/* ==========================
   PROMOTION LOGIC
========================== */
if (isset($_POST['promote_class'])) {

    $class_id = (int)$_POST['class_id'];

    $conn->begin_transaction();

    try {
        // 1. Get current class rank
        $stmt = $conn->prepare(
            "SELECT id, class_name, rank FROM classes WHERE id = ? LIMIT 1"
        );
        $stmt->bind_param("i", $class_id);
        $stmt->execute();
        $current = $stmt->get_result()->fetch_assoc();

        if (!$current) {
            throw new Exception("Class not found.");
        }

        // 2. Get next class
        $next_rank = $current['rank'] + 1;

        $stmt = $conn->prepare(
            "SELECT id, class_name FROM classes WHERE rank = ? LIMIT 1"
        );
        $stmt->bind_param("i", $next_rank);
        $stmt->execute();
        $next = $stmt->get_result()->fetch_assoc();

if (!$next || $current['rank'] >= 3) {
    throw new Exception("This is the highest class. Promotion not allowed.");
}

        // 3. Promote students
        $stmt = $conn->prepare(
            "UPDATE students SET class_id = ? WHERE class_id = ?"
        );
        $stmt->bind_param("ii", $next['id'], $class_id);
        $stmt->execute();

        // 4. Log activity (optional but professional)
        $action = "Promoted students from {$current['class_name']} to {$next['class_name']}";
        $ip = $_SERVER['REMOTE_ADDR'];

        $log = $conn->prepare(
            "INSERT INTO activity_logs (user_id, action, ip_address)
             VALUES (?,?,?)"
        );
        $log->bind_param("iss", $_SESSION['user_id'], $action, $ip);
        $log->execute();

        $conn->commit();
        $msg = "Students successfully promoted from {$current['class_name']} to {$next['class_name']}.";

    } catch (Exception $e) {
        $conn->rollback();
        $error = $e->getMessage();
    }
}

/* ==========================
   FETCH CLASSES + COUNTS
========================== */
$classes = $conn->query("
    SELECT 
        c.id,
        c.class_name,
        c.rank,
        COUNT(s.id) AS total_students
    FROM classes c
    LEFT JOIN students s ON s.class_id = c.id
    GROUP BY c.id
    ORDER BY c.rank ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Promote Students | School System</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Inter',sans-serif;
    background:#f4f6f9;
}

.wrapper{
    max-width:900px;
    margin:50px auto;
    padding:0 20px;
}

h2{
    text-align:center;
    margin-bottom:30px;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:14px;
    margin-bottom:20px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.row{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

button{
    background:#0d6efd;
    color:#fff;
    border:none;
    padding:10px 20px;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
}

button:disabled{
    background:#ccc;
    cursor:not-allowed;
}

.success{
    background:#28a745;
    color:#fff;
    padding:14px;
    border-radius:10px;
    margin-bottom:20px;
}

.error{
    background:#dc3545;
    color:#fff;
    padding:14px;
    border-radius:10px;
    margin-bottom:20px;
}

.exit{
    position:fixed;
    top:20px;
    right:30px;
    background:#ffc107;
    padding:10px 22px;
    border-radius:30px;
    color:#000;
    font-weight:600;
    text-decoration:none;
}
</style>
</head>

<body>

<a href="dashboard.php" class="exit">Exit</a>

<div class="wrapper">

<h2>Promote Students (Per Class)</h2>

<?php if($msg): ?><div class="success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php while($c = $classes->fetch_assoc()): ?>
<div class="card">
    <div class="row">
        <div>
            <h3><?= htmlspecialchars($c['class_name']) ?></h3>
            <p><?= $c['total_students'] ?> students</p>
        </div>

        <form method="POST"
              onsubmit="return confirm('Promote students from <?= $c['class_name'] ?>?');">
            <input type="hidden" name="class_id" value="<?= $c['id'] ?>">
            <button
                name="promote_class"
                <?= ((int)$c['rank'] === 3) ? 'disabled' : '' ?>

            >
                Promote →
            </button>
        </form>
    </div>
</div>
<?php endwhile; ?>

</div>
</body>
</html>
