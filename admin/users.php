<?php require '../config.php'; require '../auth.php'; 
$users = $conn->query("SELECT * FROM users");
?>
<h2>User Management</h2>
<table border="1" width="100%">
<tr>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Status</th>
<th>Action</th>
</tr>
<?php while($u=$users->fetch_assoc()): ?>
<tr>
<td><?= $u['full_name'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['role'] ?></td>
<td><?= $u['status'] ?></td>
<td>
<a href="profile.php?id=<?= $u['id'] ?>">Profile</a> |
<a href="edit_user.php?id=<?= $u['id'] ?>">Role</a> |
<a href="actions.php?action=suspend&id=<?= $u['id'] ?>">Suspend</a> |
<a href="actions.php?action=ban&id=<?= $u['id'] ?>">Ban</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<!DOCTYPE html>
<html>
<head>
<title>Teachers | Light of Rubavu</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
* {
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #f4f7f9;
    margin: 0;
    padding: 0;
}

.exit {
    position: fixed;
    top: 10px;
    right: 20px;
    background: #ffc107; /* yellow */
    padding: 10px 24px;
    border-radius: 30px;
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.exit:hover {
    background: #e0a800;
}

.wrapper {
    max-width: 1300px;
    margin: auto;
    padding: 40px;
}

.title {
    text-align: center;
    font-size: 36px;
    font-weight: 700;
    letter-spacing: 10px;
    margin-bottom: 40px;
    color: #0d6efd; /* blue heading */
    text-shadow: 1px 1px 4px rgba(0,0,0,0.1);
}

.card {
    background: #ffffff;
    padding: 20px;
    border-radius: 16px;
    margin-bottom: 30px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.form-grid > * {
    background: linear-gradient(145deg, #4CAF50, #0d6efd); /* green-blue gradient */
    color: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    transition: transform 0.2s, box-shadow 0.2s, background 0.3s;
}

.form-grid > *:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    background: linear-gradient(145deg, #ffc107, #4CAF50); /* yellow-green gradient on hover */
}

input, select, textarea {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    outline: none;
    transition: 0.3s;
}

input:focus, select:focus, textarea:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 8px rgba(13,110,253,0.3);
}

button {
    background: #4CAF50; /* green */
    color: #fff;
    padding: 12px 25px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
}

button:hover {
    background: #0d6efd; /* blue on hover */
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 15px rgba(0,0,0,0.05);
}

table th, table td {
    padding: 14px;
    text-align: left;
    font-size: 14px;
}

table th {
    background: #4CAF50;
    color: #fff;
}

tr:hover {
    background-color: #f1f1f1;
}

.photo {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #0d6efd;
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr; /* responsive single column */
    }
    .title {
        font-size: 28px;
        letter-spacing: 5px;
    }
}
</style>
<a href="settings.php" class="exit">Exit</a>
