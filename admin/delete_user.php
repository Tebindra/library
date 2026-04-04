<?php
session_start();
include("../db.php");

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Only admin can delete users
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../dashboard.php");
    exit();
}

// Get user ID
if (!isset($_GET['id'])) {
    die("Invalid request");
}

$user_id = $_GET['id'];

// Delete query
$sql = "DELETE FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $sql);

if ($result) {
    header("Location: manage_users.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>