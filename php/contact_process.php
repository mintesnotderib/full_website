<?php
require "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../webpages/contact.html?status=invalid");
    exit;
}

// Get & sanitize data
$name    = trim($_POST["name"] ?? "");
$email   = trim($_POST["email"] ?? "");
$plan    = trim($_POST["plans"] ?? "");
$subject = trim($_POST["subject"] ?? "");
$message = trim($_POST["message"] ?? "");

// Basic validation
if ($name === "" || $email === "" || $subject === "" || $message === "") {
    header("Location: ../webpages/contact.html?status=empty");
    exit;
}

// Insert securely
$stmt = $conn->prepare(
    "INSERT INTO contact_messages (name, email, plan, subject, message)
     VALUES (?, ?, ?, ?, ?)"
);

$stmt->bind_param("sssss", $name, $email, $plan, $subject, $message);

if ($stmt->execute()) {
    header("Location: ../webpages/contact.html?status=success");
} else {
    header("Location: ../webpages/contact.html?status=error");
}

$stmt->close();
$conn->close();
exit;
