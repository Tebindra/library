<?php
// Enable error reporting for development/debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
include("db.php");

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
    <title>Library Home</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
        }

        header {
            background: #333;
            padding: 15px;
            color: white;
            text-align: center;
        }

        nav {
            margin-top: 10px;
        }

        nav a {
            margin: 0 10px;
            padding: 8px 12px;
            text-decoration: none;
            background: #555;
            color: white;
            border-radius: 4px;
        }

        nav a:hover {
            background: #777;
        }

        .container {
            padding: 20px;
            text-align: center;
        }

        img.logo {
            width: 120px;
            cursor: pointer;
        }

        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background: #333;
            color: white;
            text-align: center;
            padding: 10px;
        }
    </style>
</head>
<body>

<header>
    <a href="index.php">
        <img src="images/logo.png" class="logo" alt="Logo">
    </a>

    <nav>
        <?php if (!isset($_SESSION['user_id'])) { ?>
            <a href="login.php">Login</a>
            <a href="register.php">Sign Up</a>
        <?php } else { ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php } ?>
    </nav>
</header>

<div class="container">
    <h2>Welcome to Library System</h2>
    <p>Browse and borrow books easily.</p>

    <a href="books.php">View Books</a>
</div>

<footer>
    &copy; Library Management System
</footer>

</body>
</html>