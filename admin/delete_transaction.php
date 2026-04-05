<?php
session_start();
include("../db.php");

// Auth check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../image/login.php");
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../image/dashboard.php");
    exit();
}

// Get and validate transaction ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view_transactions.php?error=Invalid transaction ID");
    exit();
}

$transaction_id = (int)$_GET['id'];

if ($transaction_id <= 0) {
    header("Location: view_transactions.php?error=Invalid transaction ID");
    exit();
}

// Check if transaction exists
$sql_check = "SELECT id FROM transactions WHERE id = ?";
$stmt_check = mysqli_prepare($conn, $sql_check);
if (!$stmt_check) {
    header("Location: view_transactions.php?error=Database error");
    exit();
}
mysqli_stmt_bind_param($stmt_check, "i", $transaction_id);
mysqli_stmt_execute($stmt_check);
$result_check = mysqli_stmt_get_result($stmt_check);

if (mysqli_num_rows($result_check) == 0) {
    mysqli_stmt_close($stmt_check);
    header("Location: view_transactions.php?error=Transaction not found");
    exit();
}
mysqli_stmt_close($stmt_check);

// Delete query
$sql = "DELETE FROM transactions WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    header("Location: view_transactions.php?error=Database error");
    exit();
}
mysqli_stmt_bind_param($stmt, "i", $transaction_id);
$result = mysqli_stmt_execute($stmt);

if ($result) {
    mysqli_stmt_close($stmt);
    header("Location: view_transactions.php?success=Transaction deleted successfully");
    exit();
} else {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    header("Location: view_transactions.php?error=Failed to delete transaction: " . urlencode($error));
    exit();
}
?>