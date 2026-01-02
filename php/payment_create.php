<?php
session_start();
require "config.php"; // adjust path if needed

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../webpages/login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

// Get POST data
$membership_id = $_POST['membership_id'] ?? '';
$method = $_POST['method'] ?? '';

if (!$membership_id || !$method) {
    die("Missing required fields");
}

// Get membership price from DB
$sql = "SELECT price FROM membership WHERE id=? AND user_id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $membership_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Membership not found");
}

$amount = $row['price'];

// Optional fields based on payment method
$bank_name = $sender_account = null;
$mobile_type = $sender_phone = null;

if ($method === 'bank') {
    $bank_name = $_POST['bank_name'] ?? '';
    $sender_account = $_POST['sender_account'] ?? '';
    if (!$bank_name || !$sender_account) {
        die("Bank details required");
    }
}

if ($method === 'mobile') {
    $mobile_type = $_POST['mobile_type'] ?? '';
    $sender_phone = $_POST['sender_phone'] ?? '';
    if (!$mobile_type || !$sender_phone) {
        die("Mobile payment details required");
    }
}

// Insert payment
$sql2 = "INSERT INTO payments (membership_id, user_id, amount, method, bank_name, sender_account, mobile_type, sender_phone)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt2 = mysqli_prepare($conn, $sql2);
mysqli_stmt_bind_param(
    $stmt2, 
    "iidsssss",
    $membership_id,
    $user_id,
    $amount,
    $method,
    $bank_name,
    $sender_account,
    $mobile_type,
    $sender_phone
);

if (mysqli_stmt_execute($stmt2)) {
    header("Location: ../webpages/payment_success.php");
    exit();
} else {
    die("Failed to create payment: " . mysqli_error($conn));
}
?>
