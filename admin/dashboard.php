<?php
session_start();

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../image/login.php");
    exit();
}

// Check role
if ($_SESSION['role'] != 'admin') {
    header("Location: ../image/dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../image/style.css">
</head>
<body>
    <?php include "../image/heading.php"; ?>
    
    <div class="dashboard-container">
        <h2>Welcome to Admin Dashboard</h2>
        <p>You are logged in as an <strong>ADMIN</strong></p>
        
        <nav>
            <ul>
                <li><a href="add_book.php">Add Book</a></li>
                <li><a href="view_books.php">View Books</a></li>
                <li><a href="manage_users.php">Manage Users</a></li>
                <li><a href="view_transactions.php">View Transactions</a></li>
                <li><a href="../image/logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</body>
</html>