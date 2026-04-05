<?php
session_start();
include("db.php");

// Fetch all available books
$sql = "SELECT * FROM books WHERE quantity > 0 ORDER BY title ASC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

$isLoggedIn = isset($_SESSION['user_id']);
$isUser = $isLoggedIn && ($_SESSION['role'] ?? '') === 'user';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Books</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .books-container {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .book-card {
            border: 1px solid #ccc;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            background: #fff;
            text-align: center;
        }

        .book-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .book-card h3 {
            color: #333;
            font-size: 18px;
            margin: 10px 0;
            font-weight: bold;
        }

        .book-card p {
            color: #666;
            font-size: 14px;
            margin: 5px 0;
        }

        .book-quantity {
            color: #27ae60;
            font-weight: bold;
            margin: 10px 0;
        }

        .borrow-btn {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }

        .borrow-btn:hover {
            background: #0056b3;
        }

        .login-prompt {
            background: #f0f0f0;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            margin: 20px 0;
        }

        .no-books {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
</head>
<body>
    <?php include "heading.php"; ?>

    <div class="books-container">
        <h2>Available Books</h2>

        <?php if (!$isLoggedIn): ?>
            <div class="login-prompt">
                <p>Please <a href="login.php">login</a> to borrow books. Don't have an account? <a href="register.php">Register here</a></p>
            </div>
        <?php endif; ?>

        <div class="books-grid">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $bookId = htmlspecialchars($row['id']);
                    $title = htmlspecialchars($row['title']);
                    $author = htmlspecialchars($row['author']);
                    $isbn = htmlspecialchars($row['isbn']);
                    $image = htmlspecialchars($row['image']);
                    $quantity = htmlspecialchars($row['quantity']);
                    ?>
                    <div class="book-card">
                        <img src="../images/<?php echo $image; ?>" alt="<?php echo $title; ?>">
                        <h3><?php echo $title; ?></h3>
                        <p><strong>Author:</strong> <?php echo $author; ?></p>
                        <p><strong>ISBN:</strong> <?php echo $isbn; ?></p>
                        <p class="book-quantity">Available: <?php echo $quantity; ?></p>
                        <?php if ($isUser): ?>
                            <a href="borrow.php?book_id=<?php echo $bookId; ?>" class="borrow-btn">Borrow Book</a>
                        <?php elseif ($isLoggedIn): ?>
                            <p style="color: #999; font-size: 12px;">Admin users cannot borrow books</p>
                        <?php endif; ?>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='no-books'><p>No books available at this time.</p></div>";
            }
            ?>
        </div>
    </div>

</body>
</html>
