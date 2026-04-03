<?php
// Enable error reporting for development/debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
$dbFile = __DIR__ . '/db.php';
if (!file_exists($dbFile)) {
    die('Database config file not found');
}
include($dbFile);

// Ensure images dir exists (retry for safe view)
$imagesDir = __DIR__ . '/../images';
if (!is_dir($imagesDir)) {
    mkdir($imagesDir, 0755, true);
}

// Fetch all books
$sql = "SELECT * FROM books";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

$bookCount = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        header {
            position: fixed;
            top: 0;
            width: 100%;
            background-color: gray;
            padding: 20px;
            text-align: center;
            color: white;
            font-size: 20px;
        }

        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: gray;
            padding: 10px;
            text-align: center;
            color: white;
        }

        .section {
            margin-top: 100px;
            margin-bottom: 60px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .card {
            width: 200px;
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            background-color: #f9f9f9;
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card p {
            margin: 5px 0;
        }
    </style>
</head>

<body>

<header>
    Library Management System
</header>

<section class="section">

    <?php if ($bookCount === 0) : ?>
        <p>No books available right now.</p>
    <?php else : ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="card">
                <?php $image = htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>
                <img src="../images/<?php echo $image; ?>" alt="Book Image">

                <p><strong>Title:</strong> <?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Author:</strong> <?php echo htmlspecialchars($row['author'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>ISBN:</strong> <?php echo htmlspecialchars($row['isbn'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Quantity:</strong> <?php echo htmlspecialchars($row['quantity'], ENT_QUOTES, 'UTF-8'); ?></p>
                <a href="borrow.php?book_id=<?php echo (int)$row['id']; ?>">Borrow Book</a>
            </div>
        <?php } ?>
    <?php endif; ?>

</section>



</body>
</html>