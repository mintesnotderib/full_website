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
<title>Admin Dashboard</title>

<style>
:root {
    --bg: #020617;
    --card: #020617;
    --border: #1e293b;
    --text: #e5e7eb;
    --muted: #94a3b8;
    --primary: #3b82f6;
    --primary-hover: #2563eb;
}

/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* BODY */
body {
    background: var(--bg);
    color: var(--text);
    font-family: Arial, sans-serif;
    min-height: 100vh;
}

/* HEADER */
.header {
    padding: 25px 40px;
    border-bottom: 1px solid var(--border);
    animation: fadeDown 0.6s ease;
}

.header h2 {
    font-size: 22px;
}

.header span {
    color: var(--primary);
}

/* MAIN */
.main {
    padding: 40px;
    animation: fadeUp 0.7s ease;
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
}

/* CARD */
.card {
    background: var(--card);
    border: 1px solid var(--border);
    padding: 25px;
    border-radius: 14px;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
}

/* CARD TITLE */
.card h3 {
    margin-bottom: 10px;
}

/* CARD TEXT */
.card p {
    color: var(--muted);
    margin-bottom: 20px;
    font-size: 14px;
}

/* BUTTON */
.btn {
    display: inline-block;
    padding: 10px 16px;
    border-radius: 8px;
    background: var(--primary);
    color: white;
    text-decoration: none;
    font-size: 14px;
    transition: background 0.2s ease;
}

.btn:hover {
    background: var(--primary-hover);
}

/* FOOTER */
.footer {
    margin-top: 40px;
    text-align: center;
    color: var(--muted);
    font-size: 13px;
}

/* ANIMATIONS */
@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeDown {
    from {
        opacity: 0;
        transform: translateY(-15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>

<body>


<!-- HEADER -->
<div class="header">
    <h2>Welcome, <span><?= htmlspecialchars($_SESSION['admin_name']) ?></span></h2>
</div>

<!-- MAIN -->
<div class="main">
    <div class="grid">

        <!-- Payments -->
        <div class="card">
            <h3>Confirm Payments</h3>
            <p>Review and approve user payments before activating memberships.</p>
            <a href="payments_list.php" class="btn">Open</a>
        </div>

        <!-- Logout -->
        <div class="card">
            <h3>Logout</h3>
            <p>Sign out securely from the admin panel.</p>
            <a href="admin_logout.php" class="btn">Logout</a>
        </div>
        <div class="card">
    <h3>Add Trainer</h3>
    <p>Register new trainers into the system.</p>
    <a href="add_trainer.php" class="btn">Add</a>
</div>

<!-- Users -->
<div class="card">
    <h3>View Users</h3>
    <p>Check all registered users and their details.</p>
    <a href="view_users.php" class="btn">View</a>
</div>

<!-- Memberships -->
<div class="card">
    <h3>View Memberships</h3>
    <p>Manage all user memberships, plans, and status.</p>
    <a href="view_memberships.php" class="btn">View</a>
</div>

<!-- Trainers -->
<div class="card">
    <h3>View Trainers</h3>
    <p>See all trainers and their details.</p>
    <a href="view_trainers.php" class="btn">View</a>
</div>

    </div>

    <div class="footer">
        ProFit Training Box • Admin Panel
    </div>
</div>

</body>
</html>
