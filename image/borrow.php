<?php
session_start();

// Check if book_id is passed
if (!isset($_GET['book_id'])) {
    die("Invalid Request");
}

$book_id = $_GET['book_id'];

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if user is normal user (not admin)
if ($_SESSION['role'] !== 'user') {
    header("Location: ../admin/dashboard.php");
    exit();
}

// Include database connection
include("db.php");

// Get user ID from session
$user_id = $_SESSION['user_id'];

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