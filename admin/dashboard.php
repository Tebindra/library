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

include("../db.php");

// Get statistics
$stats = [];

// Total books
$books_query = "SELECT COUNT(*) as count FROM books";
$books_result = mysqli_query($conn, $books_query);
$stats['total_books'] = mysqli_fetch_assoc($books_result)['count'];

// Total users
$users_query = "SELECT COUNT(*) as count FROM users WHERE role = 'user'";
$users_result = mysqli_query($conn, $users_query);
$stats['total_users'] = mysqli_fetch_assoc($users_result)['count'];

// Total transactions
$transactions_query = "SELECT COUNT(*) as count FROM transactions";
$transactions_result = mysqli_query($conn, $transactions_query);
$stats['total_transactions'] = mysqli_fetch_assoc($transactions_result)['count'];

// Total admins
$admins_query = "SELECT COUNT(*) as count FROM users WHERE role = 'admin'";
$admins_result = mysqli_query($conn, $admins_query);
$stats['total_admins'] = mysqli_fetch_assoc($admins_result)['count'];

$success_message = isset($_GET['success']) ? $_GET['success'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Library Management</title>
    <link rel="stylesheet" href="../image/style.css">
</head>
<body>

<header>
    <div class="header-content">
        <a class="library-title" href="dashboard.php">
            📚 Library Admin Panel
        </a>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="add_book.php">Add Book</a>
            <a href="view_books.php">Books</a>
            <a href="manage_users.php">Users</a>
            <a href="../image/logout.php">Logout</a>
        </nav>
    </div>
</header>

<div class="container">
    <div style="background: white; padding: 30px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
        <h1 style="color: #2c3e50; margin-bottom: 10px;">👋 Welcome to Admin Dashboard</h1>
        <p style="color: #7f8c8d;">Manage library inventory, users, and borrowing transactions</p>
    </div>

    <?php if (!empty($success_message)): ?>
        <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card">
            <h3><?php echo $stats['total_books']; ?></h3>
            <p>📚 Books in Inventory</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $stats['total_users']; ?></h3>
            <p>👥 Registered Users</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $stats['total_transactions']; ?></h3>
            <p>📋 Total Transactions</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $stats['total_admins']; ?></h3>
            <p>🛡️ Admin Accounts</p>
        </div>
    </div>

    <div class="dashboard-content">
        <h2>⚙️ Admin Tools</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
            
            <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); border-left: 4px solid #3498db;">
                <h3 style="color: #2c3e50; margin-top: 0;">📕 Book Management</h3>
                <p style="color: #7f8c8d; margin-bottom: 15px;">Add, view, and manage library books</p>
                <div style="display: flex; gap: 10px;">
                    <a href="add_book.php" style="flex: 1; padding: 10px; background: #3498db; color: white; text-decoration: none; text-align: center; border-radius: 5px; transition: all 0.3s ease;" onmouseover="this.style.background='#2980b9'" onmouseout="this.style.background='#3498db'">Add New Book</a>
                    <a href="view_books.php" style="flex: 1; padding: 10px; background: #2c3e50; color: white; text-decoration: none; text-align: center; border-radius: 5px; transition: all 0.3s ease;" onmouseover="this.style.background='#1a252f'" onmouseout="this.style.background='#2c3e50'">View All Books</a>
                </div>
            </div>

            <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); border-left: 4px solid #27ae60;">
                <h3 style="color: #2c3e50; margin-top: 0;">👥 User Management</h3>
                <p style="color: #7f8c8d; margin-bottom: 15px;">Manage user accounts and permissions</p>
                <a href="manage_users.php" style="display: block; padding: 10px; background: #27ae60; color: white; text-decoration: none; text-align: center; border-radius: 5px; transition: all 0.3s ease;" onmouseover="this.style.background='#229954'" onmouseout="this.style.background='#27ae60'">Manage Users</a>
            </div>

            <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); border-left: 4px solid #f39c12;">
                <h3 style="color: #2c3e50; margin-top: 0;">📋 Transactions</h3>
                <p style="color: #7f8c8d; margin-bottom: 15px;">View borrowing history and records</p>
                <a href="view_transactions.php" style="display: block; padding: 10px; background: #f39c12; color: white; text-decoration: none; text-align: center; border-radius: 5px; transition: all 0.3s ease;" onmouseover="this.style.background='#d68910'" onmouseout="this.style.background='#f39c12'">View Transactions</a>
            </div>

        </div>
    </div>

    <div class="dashboard-content" style="margin-top: 30px;">
        <h2>📊 Quick Statistics</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
            <div style="padding: 15px; background: #ecf0f1; border-radius: 5px;">
                <p style="color: #7f8c8d; margin: 0; font-size: 13px;">BOOKS IN INVENTORY</p>
                <h3 style="color: #2c3e50; margin: 10px 0 0 0; font-size: 24px;"><?php echo $stats['total_books']; ?></h3>
            </div>
            <div style="padding: 15px; background: #ecf0f1; border-radius: 5px;">
                <p style="color: #7f8c8d; margin: 0; font-size: 13px;">ACTIVE USERS</p>
                <h3 style="color: #2c3e50; margin: 10px 0 0 0; font-size: 24px;"><?php echo $stats['total_users']; ?></h3>
            </div>
            <div style="padding: 15px; background: #ecf0f1; border-radius: 5px;">
                <p style="color: #7f8c8d; margin: 0; font-size: 13px;">TOTAL TRANSACTIONS</p>
                <h3 style="color: #2c3e50; margin: 10px 0 0 0; font-size: 24px;"><?php echo $stats['total_transactions']; ?></h3>
            </div>
            <div style="padding: 15px; background: #ecf0f1; border-radius: 5px;">
                <p style="color: #7f8c8d; margin: 0; font-size: 13px;">ADMIN ACCOUNTS</p>
                <h3 style="color: #2c3e50; margin: 10px 0 0 0; font-size: 24px;"><?php echo $stats['total_admins']; ?></h3>
            </div>
        </div>
    </div>
</div>

<footer>
    <p>Library Management System</p>
</footer>

</body>
</html>