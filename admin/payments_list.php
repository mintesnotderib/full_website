<?php
require "../php/config.php";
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
<title>Admin – Payments</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: "Segoe UI", Tahoma, sans-serif;
    background: linear-gradient(135deg, #020617, #0f172a);
    color: #e5e7eb;
    padding: 40px 20px;
}

.container {
    max-width: 1000px;
    margin: auto;
}

/* Page title */
h1 {
    text-align: center;
    margin-bottom: 35px;
    font-size: 28px;
    color: #f8fafc;
}

/* Payment card */
.payment-card {
    background: #020617;
    border: 1px solid #1e293b;
    padding: 18px 22px;
    border-radius: 12px;
    margin-bottom: 16px;

    display: flex;
    justify-content: space-between;
    align-items: center;

    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.payment-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
}

/* Payment info */
.payment-info {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    align-items: center;
}

.payment-info span {
    font-size: 14px;
    white-space: nowrap;
}

.payment-info strong {
    color: #93c5fd;
}

/* Status badge */
.status {
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.pending {
    background: #f59e0b;
    color: #020617;
}

.paid {
    background: #22c55e;
    color: #020617;
}

/* Confirm button */
button {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.2s ease, transform 0.1s ease;
}

button:hover {
    transform: scale(1.05);
}

button:disabled {
    background: #334155;
    color: #94a3b8;
    cursor: not-allowed;
    transform: none;
}

/* Back link */
.back-link {
    display: inline-block;
    margin-top: 25px;
    text-decoration: none;
    color: #93c5fd;
    font-size: 14px;
}

.back-link:hover {
    text-decoration: underline;
}

</style>
</head>


<body>
<div class="container">
<h1>💳 Payment Confirmations</h1>

<?php
$sql = "SELECT p.id, m.name, p.amount, p.method, p.status
        FROM payments p
        JOIN membership m ON p.membership_id = m.id";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {

    $statusClass = $row['status'] === 'paid' ? 'paid' : 'pending';
    $disabled = $row['status'] === 'paid' ? 'disabled' : '';

    echo "
    <form method='POST' action='../php/payment_confirm.php'>
        <div class='payment-card'>
            <div class='payment-info'>
                <span><strong>Name:</strong> {$row['name']}</span>
                <span><strong>Amount:</strong> {$row['amount']}</span>
                <span><strong>Method:</strong> {$row['method']}</span>
                <span class='status $statusClass'>{$row['status']}</span>
            </div>

            <input type='hidden' name='payment_id' value='{$row['id']}'>
            <button $disabled>Confirm</button>
        </div>
    </form>";
}
?>
<a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>

</div>
</body>
</html>
