<?php
session_start();

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Check role
if ($_SESSION['user_role'] != 'admin') {
    header("Location: ../dashboard.php");
    exit();
}
?>

<h2>You are ADMIN</h2>

<a href="../logout.php">Logout</a>