<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Trainer</title>

<style>
body{
    background:#020617;
    font-family:Arial;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}
.card{
    background:#020617;
    border:1px solid #1e293b;
    padding:30px;
    width:420px;
    border-radius:14px;
}
h2{
    color:#e5e7eb;
    text-align:center;
    margin-bottom:20px;
}
input{
    width:100%;
    padding:12px;
    margin-bottom:14px;
    border-radius:8px;
    border:1px solid #334155;
    background:#020617;
    color:white;
}
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#3b82f6;
    color:white;
    cursor:pointer;
}
button:hover{
    background:#2563eb;
}
a{
    display:block;
    text-align:center;
    margin-top:15px;
    color:#94a3b8;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="card">
<h2>Add Trainer</h2>

<form method="POST" action="add_trainer_process.php">
    <input type="text" name="name" placeholder="Trainer Name" required>
    <input type="text" name="address" placeholder="Address" required>
    <input type="text" name="specialization" placeholder="Specialization" required>
    <input type="text" name="phone" placeholder="Phone Number" required>
    <input type="text" name="experience_level" placeholder="Experience Level" required>
    <input type="text" name="bank_account" placeholder="Bank Account" required>
    <input type="number" step="0.01" name="salary" placeholder="Salary" required>

    <button>Add Trainer</button>
</form>

<a href="admin_dashboard.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>
