<?php
session_start();
$dbFile = __DIR__ . '/db.php';
if (!file_exists($dbFile)) {
    die('Database config file not found');
}
include $dbFile;

// Check login
if (!isset($_SESSION['users_id']) && !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check role - only users can access this dashboard
$userRole = $_SESSION['role'] ?? $_SESSION['user_role'] ?? '';
if ($userRole !== 'user') {
    header("Location: ../admin/dashboard.php");
    exit();
}

$user_id = (int) ($_SESSION['users_id'] ?? $_SESSION['user_id']);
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
                <li><a href="requestcheck.php"><button type="button">Request Updates</button></a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</body>
</html>