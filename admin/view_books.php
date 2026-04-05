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

$sql = "SELECT * FROM books ORDER BY title ASC";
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
    <title>Browse Books - Admin</title>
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
            <a href="view_books.php">All Books</a>
            <a href="../image/logout.php">Logout</a>
        </nav>
    </div>
</header>

<div class="container">
    <div style="background: white; padding: 30px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="color: #2c3e50; margin-bottom: 5px;">📚 Library Books</h1>
            <p style="color: #7f8c8d; margin: 0;">Total: <?php echo count($books); ?> books in inventory</p>
        </div>
        <a href="add_book.php" style="padding: 12px 20px; background: #27ae60; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; transition: all 0.3s ease;" onmouseover="this.style.background='#229954'" onmouseout="this.style.background='#27ae60'">+ Add Book</a>
    </div>

    <?php if (count($books) > 0) { ?>
        <div class="dashboard-content">
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Cover</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>ISBN</th>
                            <th>Quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $book) { ?>
                            <tr>
                                <td style="text-align: center;">
                                    <?php if (!empty($book['image'])) { ?>
                                        <img src="../images/<?php echo htmlspecialchars($book['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($book['title']); ?>"
                                             style="width: 60px; height: 80px; object-fit: cover; border-radius: 4px;">
                                    <?php } else { ?>
                                        <div style="width: 60px; height: 80px; background: #ecf0f1; display: flex; align-items: center; justify-content: center; border-radius: 4px; color: #95a5a6; font-size: 12px;">No Image</div>
                                    <?php } ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($book['title']); ?></strong></td>
                                <td><?php echo htmlspecialchars($book['author']); ?></td>
                                <td><?php echo htmlspecialchars($book['isbn']); ?></td>
                                <td>
                                    <span style="display: inline-block; padding: 5px 10px; background: <?php echo ($book['quantity'] > 0) ? '#d4edda' : '#ffe5e5'; ?>; color: <?php echo ($book['quantity'] > 0) ? '#155724' : '#c0392b'; ?>; border-radius: 4px; font-weight: bold;">
                                        <?php echo $book['quantity']; ?> copies
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php } else { ?>
        <div class="dashboard-content" style="text-align: center; padding: 60px 20px;">
            <p style="color: #7f8c8d; font-size: 18px; margin-bottom: 20px;">No books in inventory yet.</p>
            <a href="add_book.php" class="hero-btn">Add First Book</a>
        </div>
    <?php } ?>
</div>

<footer>
    <p>Library Management System</p>
</footer>

</body>
</html>