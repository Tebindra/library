<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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

$error_message = '';
$success_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    if (empty($_POST['title']) || empty($_POST['author']) || empty($_POST['isbn']) || empty($_POST['quantity'])) {
        $error_message = "All fields are required.";
    } else {
        $title = trim($_POST['title']);
        $author = trim($_POST['author']);
        $isbn = trim($_POST['isbn']);
        $quantity = (int)$_POST['quantity'];

        if ($quantity <= 0) {
            $error_message = "Quantity must be a positive number.";
        } else {
            // Check if ISBN already exists
            $check_sql = "SELECT id FROM books WHERE isbn = ?";
            $check_stmt = mysqli_prepare($conn, $check_sql);
            mysqli_stmt_bind_param($check_stmt, "s", $isbn);
            mysqli_stmt_execute($check_stmt);
            mysqli_stmt_store_result($check_stmt);
            
            if (mysqli_stmt_num_rows($check_stmt) > 0) {
                $error_message = "A book with this serial number already exists.";
            } else {
                // Handle image upload
                if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                    $error_message = "Image upload failed.";
                } else {
                    $imageName = basename($_FILES['image']['name']);
                    $tempName = $_FILES['image']['tmp_name'];

                    // Validate image
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                    $fileType = mime_content_type($tempName);
                    if (!in_array($fileType, $allowedTypes)) {
                        $error_message = "Only JPEG, PNG, and GIF images are allowed.";
                    } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
                        $error_message = "Image size must be less than 2MB.";
                    } else {
                        $uploadDir = "../images/";
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0755, true);
                        }

                        // Generate unique name to avoid conflicts
                        $imageName = uniqid() . '_' . $imageName;
                        $uploadPath = $uploadDir . $imageName;

                        $sql = "INSERT INTO books (title, author, isbn, image, quantity) VALUES (?, ?, ?, ?, ?)";
                        $stmt = mysqli_prepare($conn, $sql);
                        mysqli_stmt_bind_param($stmt, "ssssi", $title, $author, $isbn, $imageName, $quantity);
                        $result = mysqli_stmt_execute($stmt);

                        if ($result) {
                            if (move_uploaded_file($tempName, $uploadPath)) {
                                $success_message = "Book added successfully!";
                                // Clear form by redirecting
                                header("Location: dashboard.php?success=Book added successfully");
                                exit();
                            } else {
                                // Delete the inserted book if upload fails
                                $delete_sql = "DELETE FROM books WHERE isbn = ?";
                                $delete_stmt = mysqli_prepare($conn, $delete_sql);
                                mysqli_stmt_bind_param($delete_stmt, "s", $isbn);
                                mysqli_stmt_execute($delete_stmt);
                                mysqli_stmt_close($delete_stmt);
                                $error_message = "Failed to upload image. Book not added.";
                            }
                        } else {
                            $error_message = "Database Error: " . mysqli_stmt_error($stmt);
                        }
                        mysqli_stmt_close($stmt);
                    }
                }
            }
            mysqli_stmt_close($check_stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book - Admin Dashboard</title>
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
            <a href="../image/logout.php">Logout</a>
        </nav>
    </div>
</header>

<div class="container">
    <div style="background: white; padding: 30px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
        <h1 style="color: #2c3e50; margin-bottom: 10px;">➕ Add New Book</h1>
        <p style="color: #7f8c8d;">Add a new book to the library inventory</p>
    </div>

    <?php if (!empty($error_message)): ?>
        <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>

    <?php if (!empty($success_message)): ?>
        <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>

    <div class="admin-add-book">
        <div class="admin-add-book-form">
            <form action="add_book.php" method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label for="title">Book Title *</label>
                    <input type="text" id="title" name="title" placeholder="Enter book title" required>
                </div>

                <div class="form-group">
                    <label for="author">Author Name *</label>
                    <input type="text" id="author" name="author" placeholder="Enter author name" required>
                </div>

                <div class="form-group">
                    <label for="serial_number">Serial Number *</label>
                    <input type="text" id="serial_number" name="isbn" placeholder="Enter Serial Number" required>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity *</label>
                    <input type="number" id="quantity" name="quantity" placeholder="Number of copies" min="1" required>
                </div>

                <div class="form-group">
                    <label for="image">Book Cover Image * (Max 2MB)</label>
                    <input type="file" id="image" name="image" class="file" accept="image/jpeg,image/png,image/gif" required>
                    <small style="color: #7f8c8d; display: block; margin-top: 5px;">Supported formats: JPEG, PNG, GIF</small>
                </div>

                <div class="form-group">
                    <button type="submit" style="margin-top: 20px;">Add Book to Library</button>
                </div>
            </form>
        </div>
    </div>
</div>

<footer>
    <p>Library Management System</p>
</footer>

</body>
</html>