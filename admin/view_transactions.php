<?php
session_start();
include("../db.php");

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../image/login.php");
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../image/dashboard.php");
    exit();
}

// Fetch transactions with detailed information
$sql = "SELECT t.*, u.name AS user_name, b.title AS book_title 
        FROM transactions t 
        JOIN users u ON t.user_id = u.id 
        JOIN books b ON t.book_id = b.id
        ORDER BY t.issue_date DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

$transactions = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Transactions - Admin</title>
    <link rel="stylesheet" href="../image/style.css">
</head>

<body>

<header>
    <div class="header-content">
        <a class="library-title" href="dashboard.php">
            📚 Library Admin
        </a>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="view_transactions.php">Transactions</a>
            <a href="../image/logout.php">Logout</a>
        </nav>
    </div>
</header>

<div class="container">
    <div style="background: white; padding: 30px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
        <h1 style="color: #2c3e50; margin-bottom: 5px;">📋 Borrowing Transactions</h1>
        <p style="color: #7f8c8d; margin: 0;">Total: <?php echo count($transactions); ?> transactions</p>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-message"><?php echo htmlspecialchars($_GET['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <?php if (count($transactions) > 0) { ?>
        <div class="dashboard-content">
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User Name</th>
                            <th>Book Title</th>
                            <th>Issue Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $transaction) { 
                            $is_active = empty($transaction['return_date']);
                        ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($transaction['id']); ?></strong></td>
                                <td><?php echo htmlspecialchars($transaction['user_name']); ?></td>
                                <td><?php echo htmlspecialchars($transaction['book_title']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($transaction['issue_date'])); ?></td>
                                <td>
                                    <?php if (!empty($transaction['return_date'])) { ?>
                                        <?php echo date('M d, Y', strtotime($transaction['return_date'])); ?>
                                    <?php } else { ?>
                                        <span style="color: #f39c12; font-weight: bold;">Still Borrowed</span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <span style="display: inline-block; padding: 5px 12px; background: <?php echo ($is_active) ? '#fff3cd' : '#d4edda'; ?>; color: <?php echo ($is_active) ? '#856404' : '#155724'; ?>; border-radius: 4px; font-weight: bold; font-size: 13px;">
                                        <?php echo strtoupper($transaction['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($is_active) { ?>
                                        <a href="update_transaction.php?id=<?php echo $transaction['id']; ?>" style="display: inline-block; padding: 8px 12px; background: #27ae60; color: #ecf0f1; text-decoration: none; border-radius: 4px; font-size: 13px; transition: all 0.3s ease; margin-right: 5px;" onmouseover="this.style.background='#229954'" onmouseout="this.style.background='#27ae60'">Mark Returned</a>
                                    <?php } ?>
                                    <a href="delete_transaction.php?id=<?php echo $transaction['id']; ?>" style="display: inline-block; padding: 8px 12px; background: #e74c3c; color: #ecf0f1; text-decoration: none; border-radius: 4px; font-size: 13px; transition: all 0.3s ease;" onclick="return confirm('Are you sure you want to delete this transaction?');" onmouseover="this.style.background='#c0392b'" onmouseout="this.style.background='#e74c3c'">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php } else { ?>
        <div class="dashboard-content" style="text-align: center; padding: 60px 20px;">
            <p style="color: #7f8c8d; font-size: 18px;">No transactions in the system yet.</p>
        </div>
    <?php } ?>
</div>

<footer>
    <p>Library Management System</p>
</footer>

</body>
</html>