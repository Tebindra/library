<?php
session_start();
$dbFile = __DIR__ . '/db.php';
if (!file_exists($dbFile)) {
    die('Database config file not found');
}
include $dbFile;

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check role - only users can access this dashboard
$userRole = $_SESSION['role'] ?? '';
if ($userRole !== 'user') {
    header("Location: ../admin/dashboard.php");
    exit();
}

$user_id = (int) ($_SESSION['user_id']);

// Get user info
$user_query = "SELECT name FROM users WHERE id = ?";
$user_stmt = mysqli_prepare($conn, $user_query);
mysqli_stmt_bind_param($user_stmt, "i", $user_id);
mysqli_stmt_execute($user_stmt);
$user_result = mysqli_stmt_get_result($user_stmt);
$user = mysqli_fetch_assoc($user_result);
mysqli_stmt_close($user_stmt);

// Get borrowed books count
$borrowed_count_query = "SELECT COUNT(*) as count FROM transactions WHERE user_id = ? AND return_date IS NULL";
$borrowed_count_stmt = mysqli_prepare($conn, $borrowed_count_query);
mysqli_stmt_bind_param($borrowed_count_stmt, "i", $user_id);
mysqli_stmt_execute($borrowed_count_stmt);
$borrowed_count_result = mysqli_stmt_get_result($borrowed_count_stmt);
$borrowed_count = mysqli_fetch_assoc($borrowed_count_result)['count'];
mysqli_stmt_close($borrowed_count_stmt);

// Get total books borrowed history
$history_count_query = "SELECT COUNT(*) as count FROM transactions WHERE user_id = ?";
$history_count_stmt = mysqli_prepare($conn, $history_count_query);
mysqli_stmt_bind_param($history_count_stmt, "i", $user_id);
mysqli_stmt_execute($history_count_stmt);
$history_count_result = mysqli_stmt_get_result($history_count_stmt);
$history_count = mysqli_fetch_assoc($history_count_result)['count'];
mysqli_stmt_close($history_count_stmt);

// Get currently borrowed books
$borrowed_books_query = "SELECT b.*, t.issue_date, t.id as transaction_id FROM transactions t 
                        JOIN books b ON t.book_id = b.id 
                        WHERE t.user_id = ? AND t.return_date IS NULL 
                        ORDER BY t.issue_date DESC";
$borrowed_books_stmt = mysqli_prepare($conn, $borrowed_books_query);
mysqli_stmt_bind_param($borrowed_books_stmt, "i", $user_id);
mysqli_stmt_execute($borrowed_books_stmt);
$borrowed_books_result = mysqli_stmt_get_result($borrowed_books_stmt);
$borrowed_books = mysqli_fetch_all($borrowed_books_result, MYSQLI_ASSOC);
mysqli_stmt_close($borrowed_books_stmt);

// Get recent borrowing history
$history_query = "SELECT b.title, b.author, t.issue_date, t.return_date FROM transactions t 
                  JOIN books b ON t.book_id = b.id 
                  WHERE t.user_id = ? 
                  ORDER BY t.issue_date DESC LIMIT 5";
$history_stmt = mysqli_prepare($conn, $history_query);
mysqli_stmt_bind_param($history_stmt, "i", $user_id);
mysqli_stmt_execute($history_stmt);
$history_result = mysqli_stmt_get_result($history_stmt);
$borrowing_history = mysqli_fetch_all($history_result, MYSQLI_ASSOC);
mysqli_stmt_close($history_stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "heading.php"; ?>

    <div class="container">
        <!-- Welcome Section -->
        <div class="hero" style="margin-bottom: 30px; padding: 40px 20px;">
            <h1 style="font-size: 36px; margin-bottom: 10px;">Welcome back, <?php echo htmlspecialchars($user['name']); ?>! 👋</h1>
            <p style="font-size: 18px; opacity: 0.9;">Here's your reading dashboard overview</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid" style="margin-bottom: 40px;">
            <div class="stat-card">
                <h3><?php echo $borrowed_count; ?></h3>
                <p>Books Currently Borrowed</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $history_count; ?></h3>
                <p>Total Books Borrowed</p>
            </div>
            <div class="stat-card">
                <h3><?php echo count($borrowing_history); ?></h3>
                <p>Recent Transactions</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px; margin-bottom: 40px;">

            <!-- Currently Borrowed Books -->
            <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                <h2 style="color: #2c3e50; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    📚 Currently Borrowed
                </h2>

                <?php if (empty($borrowed_books)): ?>
                    <p style="color: #7f8c8d; font-style: italic; text-align: center; padding: 20px;">
                        No books currently borrowed. <a href="books_view.php" style="color: #3498db; text-decoration: none;">Browse available books</a>
                    </p>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <?php foreach ($borrowed_books as $book): ?>
                            <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                                <img src="images/<?php echo htmlspecialchars($book['image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>"
                                     style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;">
                                <div style="flex-grow: 1;">
                                    <h4 style="margin: 0; color: #2c3e50; font-size: 16px;"><?php echo htmlspecialchars($book['title']); ?></h4>
                                    <p style="margin: 5px 0; color: #7f8c8d; font-size: 14px;">by <?php echo htmlspecialchars($book['author']); ?></p>
                                    <p style="margin: 0; color: #95a5a6; font-size: 12px;">Borrowed: <?php echo date('M d, Y', strtotime($book['issue_date'])); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Quick Actions -->
            <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
                <h2 style="color: #2c3e50; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    ⚡ Quick Actions
                </h2>

                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <a href="books_view.php" style="display: block; padding: 15px; background: linear-gradient(135deg, #3498db, #2980b9); color: #ecf0f1; text-decoration: none; border-radius: 8px; text-align: center; font-weight: bold; transition: all 0.3s ease;">
                        📖 Browse Books
                    </a>
                    <a href="requestcheck.php" style="display: block; padding: 15px; background: linear-gradient(135deg, #27ae60, #229954); color: #ecf0f1; text-decoration: none; border-radius: 8px; text-align: center; font-weight: bold; transition: all 0.3s ease;">
                        📋 My Transactions
                    </a>
                    <a href="logout.php" style="display: block; padding: 15px; background: linear-gradient(135deg, #e74c3c, #c0392b); color: #ecf0f1; text-decoration: none; border-radius: 8px; text-align: center; font-weight: bold; transition: all 0.3s ease;">
                        🚪 Logout
                    </a>
                </div>
            </div>
        </div>

        <!-- Borrowing History -->
        <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); margin-bottom: 40px;">
            <h2 style="color: #2c3e50; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                📜 Recent Borrowing History
            </h2>

            <?php if (empty($borrowing_history)): ?>
                <p style="color: #7f8c8d; font-style: italic; text-align: center; padding: 20px;">
                    No borrowing history yet. <a href="books_view.php" style="color: #3498db; text-decoration: none;">Start borrowing books</a>
                </p>
            <?php else: ?>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #ecf0f1;">
                                <th style="padding: 15px; text-align: left; color: #2c3e50; font-weight: bold;">Book Title</th>
                                <th style="padding: 15px; text-align: left; color: #2c3e50; font-weight: bold;">Author</th>
                                <th style="padding: 15px; text-align: left; color: #2c3e50; font-weight: bold;">Borrowed Date</th>
                                <th style="padding: 15px; text-align: left; color: #2c3e50; font-weight: bold;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($borrowing_history as $record): ?>
                                <tr style="border-bottom: 1px solid #ecf0f1;">
                                    <td style="padding: 15px; color: #2c3e50;"><?php echo htmlspecialchars($record['title']); ?></td>
                                    <td style="padding: 15px; color: #7f8c8d;"><?php echo htmlspecialchars($record['author']); ?></td>
                                    <td style="padding: 15px; color: #7f8c8d;"><?php echo date('M d, Y', strtotime($record['issue_date'])); ?></td>
                                    <td style="padding: 15px;">
                                        <?php if ($record['return_date']): ?>
                                            <span style="background: #27ae60; color: #ecf0f1; padding: 5px 10px; border-radius: 15px; font-size: 12px;">Returned</span>
                                        <?php else: ?>
                                            <span style="background: #f39c12; color: #ecf0f1; padding: 5px 10px; border-radius: 15px; font-size: 12px;">Borrowed</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include "footer.php"; ?>
</body>
</html>