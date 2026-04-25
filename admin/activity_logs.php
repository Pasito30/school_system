<?php 
require '../config.php'; 
require '../auth.php';

// Fetch logs with user names
$logs = $conn->query("
    SELECT l.id, l.action, l.ip_address, l.created_at, u.full_name, u.role
    FROM activity_logs l
    LEFT JOIN users u ON l.user_id = u.id
    ORDER BY l.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Activity Logs</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    margin: 0; padding: 0;
}

h2 {
    text-align: center;
    margin-top: 20px;
    color: #333;
}

.container {
    max-width: 900px;
    margin: 30px auto;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
}

table th, table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
}

table th {
    background: #4CAF50;
    color: #fff;
}

tr:hover {
    background-color: #f1f1f1;
}

.badge-role {
    padding: 4px 8px;
    border-radius: 5px;
    color: #fff;
    font-size: 12px;
}

.role-admin { background-color: #d32f2f; }
.role-moderator { background-color: #1976d2; }
.role-teacher { background-color: #388e3c; }
.role-staff { background-color: #f57c00; }
.role-student { background-color: #7b1fa2; }

.search-box {
    margin-bottom: 15px;
    text-align: right;
}

.search-box input {
    padding: 7px 10px;
    width: 250px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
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
<a href="settings.php" class="exit">Exit</a>
<body>

<div class="container">
<h2>Activity Logs</h2>

<div class="search-box">
    <input type="text" id="searchInput" placeholder="Search logs...">
</div>

<table id="logsTable">
<tr>
<th>#</th>
<th>User</th>
<th>Role</th>
<th>Action</th>
<th>IP Address</th>
<th>Date</th>
</tr>

<?php $count=1; while($l=$logs->fetch_assoc()): ?>
<tr>
<td><?= $count++ ?></td>
<td><?= htmlspecialchars($l['full_name'] ?? 'Unknown') ?></td>
<td>
<span class="badge-role role-<?= strtolower($l['role'] ?? 'student') ?>">
<?= ucfirst($l['role'] ?? 'Unknown') ?>
</span>
</td>
<td><?= htmlspecialchars($l['action']) ?></td>
<td><?= htmlspecialchars($l['ip_address']) ?></td>
<td><?= date('d M Y, H:i', strtotime($l['created_at'])) ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>

<script>
// Simple search filter
const searchInput = document.getElementById('searchInput');
const table = document.getElementById('logsTable');

searchInput.addEventListener('keyup', function(){
    let filter = searchInput.value.toLowerCase();
    let rows = table.getElementsByTagName('tr');
    for(let i=1; i<rows.length; i++){
        let rowText = rows[i].innerText.toLowerCase();
        rows[i].style.display = rowText.includes(filter) ? '' : 'none';
    }
});
</script>

</body>
</html>
