<?php
session_start();
include '../config.php';

if (empty($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header('Location: ../login.php');
    exit;
}

$teacher_id = $_SESSION['user_id'];

// Fetch teacher info
$stmt = $conn->prepare("SELECT * FROM teachers WHERE id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
$teacher = $result->fetch_assoc();

// Handle profile update
if(isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE teachers SET name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $email, $teacher_id);
    $stmt->execute();

    header("Location: profile.php?success=1");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
</head>
<body>
    <h1>My Profile</h1>
    <a href="teacher_dashboard.php">Back to Dashboard</a>

    <?php if(isset($_GET['success'])): ?>
        <p style="color:green;">Profile updated successfully!</p>
    <?php endif; ?>

    <form method="post" action="">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($teacher['name']) ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($teacher['email']) ?>" required><br><br>

        <button type="submit" name="update_profile">Update Profile</button>
    </form>
</body>
</html>
