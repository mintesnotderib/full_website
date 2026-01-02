<?php
require "config.php";

$payment_id = $_POST['payment_id'];

mysqli_begin_transaction($conn);

try {
    mysqli_query($conn,
        "UPDATE payments
         SET status='paid', paid_at=NOW()
         WHERE id=$payment_id"
    );

    mysqli_query($conn,
        "UPDATE membership
         SET status='active'
         WHERE id = (
            SELECT membership_id FROM payments WHERE id=$payment_id
         )"
    );

    mysqli_commit($conn);
    $success = true;

} catch (Exception $e) {
    mysqli_rollback($conn);
    $success = false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Status</title>

<style>
body {
    margin: 0;
    height: 100vh;
    background: #020617;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: Arial, sans-serif;
}

.box {
    background: #020617;
    border: 1px solid #1e293b;
    padding: 40px;
    border-radius: 14px;
    text-align: center;
    width: 360px;
    box-shadow: 0 0 20px rgba(0,0,0,0.6);
}

.success {
    color: #22c55e;
    font-size: 22px;
    margin-bottom: 15px;
}

.error {
    color: #ef4444;
    font-size: 22px;
    margin-bottom: 15px;
}

p {
    color: #94a3b8;
    margin-bottom: 25px;
}

a {
    display: inline-block;
    padding: 10px 18px;
    background: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 6px;
}

a:hover {
    background: #2563eb;
}
</style>

<?php if ($success): ?>
<meta http-equiv="refresh" content="2;url=../admin/payments_list.php">
<?php endif; ?>


</head>
<body>

<div class="box">
<?php if ($success): ?>
    <div class="success">✅ Payment Confirmed</div>
    <p>Membership is now active.</p>
    <a href="../admin/payments_list.php">Back to Payments</a>
<?php else: ?>
    <div class="error">❌ Error</div>
    <p>Payment confirmation failed.</p>
    <a href="../admin/payments_list.php">Go Back</a>
<?php endif; ?>
</div>

</body>
</html>
