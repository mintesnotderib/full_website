<?php
session_start();
$servername = "localhost";
$username = "admin";
$password = "Admin@123";
$database = "rym_website";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


?>
