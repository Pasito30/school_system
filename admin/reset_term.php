<?php
require '../config.php';
require '../auth.php';

/* FETCH ACTIVE TERM */
$term = $conn->query("SELECT * FROM academic_terms WHERE is_active=1 LIMIT 1")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* CLOSE CURRENT TERM */
    $conn->query("
        UPDATE academic_terms
        SET is_active=0, end_date=CURDATE()
        WHERE is_active=1
    ");

    /* CREATE NEXT TERM */
    $next_term = "Term " . ((int) filter_var($term['term_name'], FILTER_SANITIZE_NUMBER_INT) + 1);

    $stmt = $conn->prepare("
        INSERT INTO academic_terms (term_name, start_date, is_active)
        VALUES (?, CURDATE(), 1)
    ");
    $stmt->bind_param("s", $next_term);
    $stmt->execute();

    header("Location: reset_term.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Academic Term</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body{font-family:Poppins;background:#eef2ff;margin:0}
.card{background:#fff;margin:80px auto;padding:40px;width:500px;border-radius:18px;text-align:center;box-shadow:0 20px 40px rgba(0,0,0,.2)}
.btn{padding:12px 24px;border-radius:30px;border:none;font-weight:600;cursor:pointer}
.btn-danger{background:#dc3545;color:#fff}
.btn-back{background:#6c757d;color:#fff;text-decoration:none}
.success{background:#d4edda;color:#155724;padding:15px;border-radius:10px;margin-bottom:20px}
</style>
</head>
<body>

<div class="card">
<h2>🔁 End Academic Term</h2>

<?php if(isset($_GET['success'])): ?>
<div class="success">✅ Term reset successfully</div>
<?php endif; ?>

<p><strong>Current Term:</strong> <?= htmlspecialchars($term['term_name']) ?></p>
<p>Ending this term will:</p>

<ul style="text-align:left">
<li>✔ Lock current term reports</li>
<li>✔ Start a new term</li>
<li>✔ Keep all payment history</li>
</ul>

<form method="POST" onsubmit="return confirm('Are you sure you want to end this term?');">
<button class="btn btn-danger">🚨 End Term & Start New</button>
</form>

<br>
<a href="report_finance.php" class="btn btn-back">⬅ Back</a>
</div>

</body>
</html>
