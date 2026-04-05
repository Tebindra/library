<?php
session_start();
include("../db.php");

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../image/login.php");
    exit();
}

// Only admin can delete users
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../image/dashboard.php");
    exit();
}

// Get and validate user ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manage_users.php?error=Invalid user ID");
    exit();
}

$user_id = (int)$_GET['id'];

if ($user_id <= 0) {
    header("Location: manage_users.php?error=Invalid user ID");
    exit();
}

// Prevent admin from deleting themselves
if ($user_id == $_SESSION['user_id']) {
    header("Location: manage_users.php?error=Cannot delete your own account");
    exit();
}

// Check if user exists
$sql_check = "SELECT id FROM users WHERE id = ?";
$stmt_check = mysqli_prepare($conn, $sql_check);
if (!$stmt_check) {
    header("Location: manage_users.php?error=Database error");
    exit();
}
mysqli_stmt_bind_param($stmt_check, "i", $user_id);
mysqli_stmt_execute($stmt_check);
$result_check = mysqli_stmt_get_result($stmt_check);

if (mysqli_num_rows($result_check) == 0) {
    mysqli_stmt_close($stmt_check);
    header("Location: manage_users.php?error=User not found");
    exit();
}
mysqli_stmt_close($stmt_check);

// Delete query
$sql = "DELETE FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    header("Location: manage_users.php?error=Database error");
    exit();
}
mysqli_stmt_bind_param($stmt, "i", $user_id);
$result = mysqli_stmt_execute($stmt);

if ($result) {
    mysqli_stmt_close($stmt);
    header("Location: manage_users.php?success=User deleted successfully");
    exit();
} else {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    header("Location: manage_users.php?error=Failed to delete user: " . urlencode($error));
    exit();
}
?>