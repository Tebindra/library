<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("db.php");

// Fetch all books
$sql = "SELECT * FROM books";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

$books = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Books - Library Management</title>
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
                    <a href="../admin/dashboard.php">Admin Dashboard</a>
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
    <h2 style="color: #ecf0f1; text-align: center; margin-bottom: 30px;">All Available Books</h2>

    <?php if (count($books) > 0) { ?>
        <div class="books-grid">
            <?php foreach ($books as $book) { ?>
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
                            <span class="book-quantity">
                                <?php 
                                if ($book['quantity'] > 0) {
                                    echo htmlspecialchars($book['quantity']) . ' Available';
                                } else {
                                    echo '<span style="color: #e74c3c;">Out of Stock</span>';
                                }
                                ?>
                            </span>
                        </div>
                        <div class="book-action">
                            <?php if (isset($_SESSION['user_id'])) { ?>
                                <?php if ($book['quantity'] > 0) { ?>
                                    <button class="btn-borrow" onclick="borrowBook(<?php echo $book['id']; ?>)">Borrow Now</button>
                                <?php } else { ?>
                                    <button class="btn-borrow" style="background: #95a5a6; cursor: not-allowed;" disabled>Out of Stock</button>
                                <?php } ?>
                            <?php } else { ?>
                                <a href="login.php" class="btn-borrow">Login to Borrow</a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div style="background: white; padding: 40px; border-radius: 8px; text-align: center;">
            <p style="color: #7f8c8d; font-size: 18px;">No books available at the moment.</p>
        </div>
    <?php } ?>
</div>

<footer>
    <p>Library Management System</p>
</footer>

<script>
function borrowBook(bookId) {
    if (confirm('Proceed to borrow this book?')) {
        window.location.href = 'borrow.php?book_id=' + bookId;
    }
}
</script>

</body>
</html>
