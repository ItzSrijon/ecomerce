<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

$conn = mysqli_connect("localhost", "root", "", "Ecommerce_Management");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}