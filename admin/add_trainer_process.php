<?php
session_start();
require "../php/config.php";

if (!isset($_SESSION['admin_id'])) {
    die("Unauthorized access");
}

$name = $_POST['name'] ?? '';
$address = $_POST['address'] ?? '';
$specialization = $_POST['specialization'] ?? '';
$phone = $_POST['phone'] ?? '';
$experience = $_POST['experience_level'] ?? '';
$bank = $_POST['bank_account'] ?? '';
$salary = $_POST['salary'] ?? '';

if (
    empty($name) || empty($address) || empty($specialization) ||
    empty($phone) || empty($experience) || empty($bank) || empty($salary)
) {
    die("All fields are required");
}

$sql = "INSERT INTO trainers
(name, address, specialization, phone, experience_level, bank_account, salary)
VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "ssssssd",
    $name,
    $address,
    $specialization,
    $phone,
    $experience,
    $bank,
    $salary
);

mysqli_stmt_execute($stmt);

header("Location: admin_dashboard.php");
exit();
