<?php
session_start();
include("db.php");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if user is normal user (not admin)
$userRole = $_SESSION['role'] ?? '';
if ($userRole !== 'user') {
    header("Location: ../admin/dashboard.php");
    exit();
}

// Check if book_id is passed and valid
if (!isset($_GET['book_id']) || !is_numeric($_GET['book_id'])) {
    header("Location: index.php?error=Invalid book ID");
    exit();
}

$book_id = (int)$_GET['book_id'];
if ($book_id <= 0) {
    header("Location: index.php?error=Invalid book ID");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

// Check if book exists and has quantity
$sql_check = "SELECT quantity FROM books WHERE id = ?";
$stmt_check = mysqli_prepare($conn, $sql_check);
if (!$stmt_check) {
    header("Location: index.php?error=Database error");
    exit();
}
mysqli_stmt_bind_param($stmt_check, "i", $book_id);
mysqli_stmt_execute($stmt_check);
$result_check = mysqli_stmt_get_result($stmt_check);

if (mysqli_num_rows($result_check) == 0) {
    mysqli_stmt_close($stmt_check);
    header("Location: index.php?error=Book not found");
    exit();
}

$book = mysqli_fetch_assoc($result_check);
mysqli_stmt_close($stmt_check);

if ($book['quantity'] <= 0) {
    header("Location: index.php?error=Book not available");
    exit();
}

// Current date
$issue_date = date("Y-m-d");

// Insert transaction
$sql = "INSERT INTO transactions (user_id, book_id, issue_date, status) VALUES (?, ?, ?, 'borrowed')";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    header("Location: index.php?error=Database error");
    exit();
}
mysqli_stmt_bind_param($stmt, "iis", $user_id, $book_id, $issue_date);
$result = mysqli_stmt_execute($stmt);

if (!$result) {
    mysqli_stmt_close($stmt);
    header("Location: index.php?error=Failed to borrow book");
    exit();
}
mysqli_stmt_close($stmt);

// Update book quantity
$sql2 = "UPDATE books SET quantity = quantity - 1 WHERE id = ?";
$stmt2 = mysqli_prepare($conn, $sql2);
if (!$stmt2) {
    header("Location: index.php?error=Database error");
    exit();
}
mysqli_stmt_bind_param($stmt2, "i", $book_id);
$result2 = mysqli_stmt_execute($stmt2);

if (!$result2) {
    mysqli_stmt_close($stmt2);
    header("Location: index.php?error=Failed to update book quantity");
    exit();
}
mysqli_stmt_close($stmt2);

header("Location: dashboard.php?success=Book borrowed successfully");
exit();
?>