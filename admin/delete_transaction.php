<?php
session_start();
include("../db.php");

// Auth check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../dashboard.php");
    exit();
}

// Get transaction ID
if (!isset($_GET['id'])) {
    die("Invalid request");
}

$transaction_id = $_GET['id'];

// Delete query
$sql = "DELETE FROM transactions WHERE id = '$transaction_id'";
$result = mysqli_query($conn, $sql);

if ($result) {
    header("Location: view_transactions.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>