<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) && !isset($_SESSION['users_id'])) {
    header("Location: ../image/login.php");
    exit();
}

// Check if user is admin
if (($_SESSION['role'] ?? $_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: ../image/dashboard.php");
    exit();
}
?>