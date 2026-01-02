<?php
session_start();
require "../php/config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

/* Get latest payment + membership */
$sql = "
SELECT 
    m.plan,
    m.price,
    m.status AS membership_status,
    p.status AS payment_status
FROM payments p
JOIN membership m ON p.membership_id = m.id
WHERE p.user_id = ?
ORDER BY p.id DESC
LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("No payment found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Submitted</title>

<style>
* {
    box-sizing: border-box;
    font-family: "Poppins", Arial, sans-serif;
}

body {
    background: radial-gradient(circle at top, #1a1a1a, #050505);
    color: #eaeaea;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

/* Card */
.box {
    background: linear-gradient(145deg, #161616, #1f1f1f);
    padding: 35px 30px;
    border-radius: 18px;
    text-align: center;
    width: 420px;
    box-shadow:
        0 20px 40px rgba(0,0,0,0.7),
        inset 0 0 0 1px rgba(255,255,255,0.05);
}

/* Title */
h1 {
    color: green;
    margin-bottom: 20px;
    font-size: 28px;
}

/* Info text */
p {
    margin: 10px 0;
    font-size: 15px;
    color: #cfcfcf;
}

/* Status rows */
.status {
    margin: 14px 0;
    font-size: 16px;
    font-weight: 600;
}

/* Status colors */
.pending {
    color: #00ff44ff;
}

.active {
    color: #00e676;
}

/* Divider */
.divider {
    height: 1px;
    background: rgba(255,255,255,0.1);
    margin: 20px 0;
}

/* Buttons */
a {
    display: inline-block;
    margin: 12px 8px 0;
    padding: 10px 22px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s ease;
}

/* User button */
a:not(.admin) {
    background: linear-gradient(90deg, orange, #00ff44ff);
    color: #111;
}

a:not(.admin):hover {
    background: #fff;
    transform: translateY(-2px);
}

/* Admin button */
a.admin {
    background: transparent;
    border: 1px solid green;
    color: green;
}

a.admin:hover {
    background: green;
    color: #111;
}

/* Responsive */
@media (max-width: 480px) {
    .box {
        width: 90%;
        padding: 28px 22px;
    }
}
</style>

</head>

<body>

<div class="box">
    <h1>Payment Submitted ⏳</h1>

    <p><strong>Plan:</strong> <?= htmlspecialchars($data['plan']) ?></p>
    <p><strong>Price:</strong> $<?= htmlspecialchars($data['price']) ?></p>

    <p class="status pending">
        Payment Status: <?= htmlspecialchars($data['payment_status']) ?>
    </p>

    <p class="status <?= $data['membership_status'] === 'active' ? 'active' : 'pending' ?>">
        Membership Status: <?= htmlspecialchars($data['membership_status']) ?>
    </p>

    <p>
        Your payment is waiting for <strong>admin confirmation</strong>.
        Once approved, your membership will be activated.
    </p>

    <a href="membership.html">Back to Membership</a>
    <a href="../admin/admin_login.php" class="admin">Admin</a>
</div>

</body>
</html>
