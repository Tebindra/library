<?php
session_start();
include "db.php";

// Check login
if (!isset($_SESSION['users_id'])) {
    header("Location: login.php");
    exit();
}

// Check role - only users can access this dashboard
if ($_SESSION['role'] != 'user') {
    header("Location: ../admin/dashboard.php");
    exit();
}

$user_id = $_SESSION['users_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "heading.php"; ?>
    
    <div class="dashboard-container">
        <h2>Welcome to Your Dashboard</h2>
        <p>You are logged in as a <strong>USER</strong></p>
        
        <nav>
            <ul>
                <li><a href="borrow.php">Borrow Book</a></li>
                <li><a href="dashboard.php">My Books</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</body>
</html>