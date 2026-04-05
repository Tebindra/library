<?php
include("auth_check.php");
include("../db.php");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    if (empty($_POST['title']) || empty($_POST['author']) || empty($_POST['isbn']) || empty($_POST['quantity'])) {
        die("All fields are required.");
    }

    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $isbn = trim($_POST['isbn']);
    $quantity = (int)$_POST['quantity'];

    if ($quantity <= 0) {
        die("Quantity must be a positive number.");
    }

    // Check if ISBN already exists
    $check_sql = "SELECT id FROM books WHERE isbn = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "s", $isbn);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);
    if (mysqli_stmt_num_rows($check_stmt) > 0) {
        die("A book with this ISBN already exists.");
    }
    mysqli_stmt_close($check_stmt);

    // Handle image upload
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        die("Image upload failed.");
    }

    $imageName = basename($_FILES['image']['name']);
    $tempName = $_FILES['image']['tmp_name'];

    // Validate image
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $fileType = mime_content_type($tempName);
    if (!in_array($fileType, $allowedTypes)) {
        die("Only JPEG, PNG, and GIF images are allowed.");
    }

    $maxSize = 2 * 1024 * 1024; // 2MB
    if ($_FILES['image']['size'] > $maxSize) {
        die("Image size must be less than 2MB.");
    }

    $uploadDir = "../images/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $uploadPath = $uploadDir . $imageName;

    // Generate unique name to avoid conflicts
    $imageName = uniqid() . '_' . $imageName;
    $uploadPath = $uploadDir . $imageName;

    $sql = "INSERT INTO books (title, author, isbn, image, quantity) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $title, $author, $isbn, $imageName, $quantity);
    $result = mysqli_stmt_execute($stmt);

    if ($result) {
        if (move_uploaded_file($tempName, $uploadPath)) {
            // Success, redirect to dashboard
            header("Location: dashboard.php?success=Book added successfully");
            exit();
        } else {
            // Delete the inserted book if upload fails
            $delete_sql = "DELETE FROM books WHERE isbn = ?";
            $delete_stmt = mysqli_prepare($conn, $delete_sql);
            mysqli_stmt_bind_param($delete_stmt, "s", $isbn);
            mysqli_stmt_execute($delete_stmt);
            mysqli_stmt_close($delete_stmt);
            die("Failed to upload image. Book not added.");
        }
    } else {
        die("Database Error: " . mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);
}
?>

<div class="admin-add-book">
    <form action="add_book.php" method="POST" enctype="multipart/form-data">
        
        <input type="text" name="title" placeholder="Book Title" required><br>
        <input type="text" name="author" placeholder="Author" required><br>
        <input type="text" name="isbn" placeholder="ISBN" required><br>
        <input type="file" name="image" class="file" required><br>
        <input type="number" name="quantity" placeholder="Quantity" required><br>

        <button type="submit">Add Book</button>
    </form>
</div>