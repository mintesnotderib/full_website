<?php
session_start();
require "../php/config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$sql = "SELECT * FROM trainers";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Trainers</title>
<link rel="stylesheet" href="admin_style.css">
</head>
<body>

<div class="header">
    <h2>All Trainers</h2>
</div>

<div class="main">
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Specialization</th>
            <th>Phone</th>
            <th>Experience Level</th>
            <th>Bank Account</th>
            <th>Salary</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><?= htmlspecialchars($row['specialization']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['experience_level']) ?></td>
            <td><?= htmlspecialchars($row['bank_account']) ?></td>
            <td><?= htmlspecialchars($row['salary']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="admin_dashboard.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>
