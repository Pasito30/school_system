<?php require '../config.php'; require '../auth.php';
$id=$_GET['id'];
$user=$conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
?>

<form method="post">
<input name="name" value="<?= $user['full_name'] ?>">
<select name="role">
<option>admin</option>
<option>moderator</option>
<option>teacher</option>
<option>staff</option>
<option>student</option>
</select>
<button name="save">Save</button>
</form>

<?php
if(isset($_POST['save'])){
$conn->query("UPDATE users SET 
full_name='$_POST[name]', role='$_POST[role]' WHERE id=$id");
header("Location: users.php");
}
?>
