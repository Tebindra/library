<?php
session_start();

// Check if book_id is passed
if (!isset($_GET['book_id']) || !is_numeric($_GET['book_id'])) {
    die("Invalid Request");
}

$book_id = (int)$_GET['book_id'];

// Check if user is logged in
if (!isset($_SESSION['user_id']) && !isset($_SESSION['users_id'])) {
    header("Location: login.php");
    exit();
}

// Check if user is normal user (not admin)
$userRole = $_SESSION['role'] ?? $_SESSION['user_role'] ?? '';
if ($userRole !== 'user') {
    header("Location: ../admin/dashboard.php");
    exit();
}

// Include database connection
$dbFile = __DIR__ . '/db.php';
if (!file_exists($dbFile)) {
    die('Database config file not found');
}
include($dbFile);

// Get user ID from session
$user_id = (int)($_SESSION['user_id'] ?? $_SESSION['users_id']);

// Current date
$issue_date = date("Y-m-d");

// Insert transaction
$sql = "INSERT INTO transactions (user_id, book_id, issue_date, status) 
        VALUES ('$user_id', '$book_id', '$issue_date', 'borrowed')";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error: " . mysqli_error($conn));
}

// Update book quantity
$sql2 = "UPDATE books 
         SET quantity = quantity - 1 
         WHERE id = '$book_id'";

$result2 = mysqli_query($conn, $sql2);

if (!$result2) {
    die("Error updating quantity: " . mysqli_error($conn));
}

echo "Your request has been sent to the librarian.<br>";
echo '<a href="index.php">Go Back</a>';
?>