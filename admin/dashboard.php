<?php
session_start();

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../image/login.php");
    exit();
}

// Check role
if ($_SESSION['user_role'] != 'admin') {
    header("Location: ../image/dashboard.php");
    exit();
}
?>

<h2>You are ADMIN</h2>

<a href="../logout.php">Logout</a>