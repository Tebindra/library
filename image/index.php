<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("db.php");

// Fetch featured books
$sql = "SELECT * FROM books LIMIT 6";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="header-content">
        <a class="library-title" href="index.php">
            📚 Library System
        </a>

        <nav>
            <?php if (!isset($_SESSION['user_id'])) { ?>
                <a href="login.php">Login</a>
                <a href="register.php">Sign Up</a>
            <?php } else { 
                $role = $_SESSION['role'] ?? 'user';
                if ($role === 'admin') {
            ?>
                    <a href="../admin/dashboard.php">admin Dashboard</a>
                    <a href="logout.php">Logout</a>
                <?php } else { ?>
                    <a href="dashboard.php">My Dashboard</a>
                    <a href="logout.php">Logout</a>
                <?php } ?>
            <?php } ?>
        </nav>
    </div>
</header>

<div class="container">
    <div class="hero">
        <h1>Welcome to Library Management</h1>
        <p>Browse thousands of books and manage your borrowing history</p>
        <?php if (!isset($_SESSION['user_id'])) { ?>
            <a href="register.php" class="hero-btn">Get Started</a>
        <?php } else { ?>
            <a href="books.php" class="hero-btn">Browse Books</a>
        <?php } ?>
    </div>

    <h2 style="color: #ecf0f1; text-align: center; margin-bottom: 30px;">Featured Books</h2>

    <div class="books-grid">
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while ($book = mysqli_fetch_assoc($result)) {
        ?>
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
                    <div class="book-details">
                        <span class="book-serial-number">Serial Number: <?php echo htmlspecialchars($book['isbn']); ?></span>
                        <span class="book-quantity"><?php echo htmlspecialchars($book['quantity']); ?> Available</span>
                    </div>
                    <div class="book-action">
                        <?php if (isset($_SESSION['user_id'])) { ?>
                            <button class="btn-borrow" onclick="borrowBook(<?php echo $book['id']; ?>)">Borrow</button>
                        <?php } else { ?>
                            <a href="login.php" class="btn-borrow">Borrow</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php 
            }
        } else {
            echo "<p style='color: #ecf0f1; text-align: center; grid-column: 1/-1;'>No books available yet.</p>";
        }
        ?>
    </div>
</div>

<footer>
    <p>Library Management System</p>
</footer>

<script>
function borrowBook(bookId) {
    if (confirm('Borrow this book?')) {
        window.location.href = 'borrow.php?id=' + bookId;
    }
}
</script>

</body>
</html>