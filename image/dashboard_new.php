<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("db.php");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user info
$user_id = $_SESSION['user_id'];
$user_query = "SELECT name FROM users WHERE id = ?";
$user_stmt = mysqli_prepare($conn, $user_query);
mysqli_stmt_bind_param($user_stmt, "i", $user_id);
mysqli_stmt_execute($user_stmt);
$user_result = mysqli_stmt_get_result($user_stmt);
$user = mysqli_fetch_assoc($user_result);
mysqli_stmt_close($user_stmt);

// Get borrowed books count
$borrowed_count_query = "SELECT COUNT(*) as count FROM borrowings WHERE user_id = ? AND return_date IS NULL";
$borrowed_count_stmt = mysqli_prepare($conn, $borrowed_count_query);
mysqli_stmt_bind_param($borrowed_count_stmt, "i", $user_id);
mysqli_stmt_execute($borrowed_count_stmt);
$borrowed_count_result = mysqli_stmt_get_result($borrowed_count_stmt);
$borrowed_count = mysqli_fetch_assoc($borrowed_count_result)['count'];
mysqli_stmt_close($borrowed_count_stmt);

// Get user's borrowed books
$borrowed_books_query = "SELECT b.*, br.borrow_date, br.id as borrow_id FROM borrowings br 
                        JOIN books b ON br.book_id = b.id 
                        WHERE br.user_id = ? AND br.return_date IS NULL";
$borrowed_books_stmt = mysqli_prepare($conn, $borrowed_books_query);
mysqli_stmt_bind_param($borrowed_books_stmt, "i", $user_id);
mysqli_stmt_execute($borrowed_books_stmt);
$borrowed_books_result = mysqli_stmt_get_result($borrowed_books_stmt);
$borrowed_books = mysqli_fetch_all($borrowed_books_result, MYSQLI_ASSOC);
mysqli_stmt_close($borrowed_books_stmt);

// Get user's borrowing history
$history_query = "SELECT b.title, b.author, br.borrow_date, br.return_date FROM borrowings br 
                  JOIN books b ON br.book_id = b.id 
                  WHERE br.user_id = ? 
                  ORDER BY br.borrow_date DESC LIMIT 10";
$history_stmt = mysqli_prepare($conn, $history_query);
mysqli_stmt_bind_param($history_stmt, "i", $user_id);
mysqli_stmt_execute($history_stmt);
$history_result = mysqli_stmt_get_result($history_stmt);
$history = mysqli_fetch_all($history_result, MYSQLI_ASSOC);
mysqli_stmt_close($history_stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Library Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="header-content">
        <a class="library-title" href="index.php">
            📚 Library System
        </a>

        <nav>
            <a href="books_view.php">Browse Books</a>
            <a href="dashboard.php">My Dashboard</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<div class="container">
    <div style="background: white; padding: 30px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
        <h1 style="color: #2c3e50; margin-bottom: 10px;">Welcome, <?php echo htmlspecialchars($user['name']); ?>! 👋</h1>
        <p style="color: #7f8c8d;">Manage your borrowed books and borrowing history</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3><?php echo $borrowed_count; ?></h3>
            <p>Books Borrowed</p>
        </div>
        <div class="stat-card">
            <h3><?php echo count($history); ?></h3>
            <p>Total Borrowings</p>
        </div>
    </div>

    <div class="dashboard-content">
        <h2>📚 Currently Borrowed Books</h2>
        
        <?php if (count($borrowed_books) > 0) { ?>
            <div class="books-grid" style="margin-top: 20px;">
                <?php foreach ($borrowed_books as $book) { ?>
                    <div class="book-card">
                        <div class="book-image">
                            <?php if (!empty($book['image'])) { ?>
                                <img src="<?php echo htmlspecialchars($book['image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                            <?php } else { ?>
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #ecf0f1; color: #95a5a6;">No Image</div>
                            <?php } ?>
                        </div>
                        <div class="book-info">
                            <div class="book-title"><?php echo htmlspecialchars($book['title']); ?></div>
                            <div class="book-author">By: <?php echo htmlspecialchars($book['author']); ?></div>
                            <div style="font-size: 13px; color: #7f8c8d; margin-bottom: 10px;">
                                Borrowed: <?php echo date('M d, Y', strtotime($book['borrow_date'])); ?>
                            </div>
                            <div class="book-action">
                                <button class="btn-return" onclick="returnBook(<?php echo $book['borrow_id']; ?>)">Return Book</button>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div style="background: #ecf0f1; padding: 30px; border-radius: 8px; text-align: center; margin-top: 20px;">
                <p style="color: #7f8c8d; margin-bottom: 20px;">You haven't borrowed any books yet.</p>
                <a href="books_view.php" class="hero-btn">Browse Books</a>
            </div>
        <?php } ?>
    </div>

    <div class="dashboard-content" style="margin-top: 30px;">
        <h2>📋 Borrowing History</h2>
        
        <?php if (count($history) > 0) { ?>
            <table style="margin-top: 20px;">
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Borrowed Date</th>
                        <th>Returned Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $h) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($h['title']); ?></td>
                            <td><?php echo htmlspecialchars($h['author']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($h['borrow_date'])); ?></td>
                            <td><?php echo $h['return_date'] ? date('M d, Y', strtotime($h['return_date'])) : '<span style="color: #f39c12;">Still Borrowed</span>'; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p style="color: #7f8c8d; text-align: center; margin-top: 20px;">No borrowing history yet.</p>
        <?php } ?>
    </div>
</div>

<footer>
    <p>Library Management System</p>
</footer>

<script>
function returnBook(borrowId) {
    if (confirm('Are you sure you want to return this book?')) {
        window.location.href = 'return_book.php?id=' + borrowId;
    }
}
</script>

</body>
</html>
