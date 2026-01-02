<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);


require "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request");
}

if (!isset($_SESSION['user_id'])) {
    die("Login required");
}

$user_id = $_SESSION['user_id'];
$name    = $_POST['name'];

$phone   = $_POST['phone'];
$plan    = $_POST['plan'];

/* SECURE PRICE LOGIC */
$prices = [
    "Monthly"   => 600,
    "quarterly" => 1500,
    "yearly"    => 5000
];

if (!isset($prices[$plan])) {
    die("Invalid plan");
}

$price = $prices[$plan];

$sql = "INSERT INTO membership (user_id, name,  phone, plan, price, status)
        VALUES (?, ?, ?, ?, ?, 'pending')";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "isssd",
    $user_id, $name,  $phone, $plan, $price
);

try {
    mysqli_stmt_execute($stmt);
} catch (mysqli_sql_exception $e) {

    if ($e->getCode() == 1062) {
        // Duplicate phone number
        echo "<script>
            alert('This phone number is already registered.');
            window.history.back();
        </script>";
        exit;
    }

    // Other database error
    die("Database error: " . $e->getMessage());
}


$membership_id = mysqli_insert_id($conn);

/* REDIRECT TO PAYMENT */
header("Location: ../webpages/payment.php?mid=$membership_id");
exit;
