<?php
include("auth_check.php");
include("../db.php");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $quantity = $_POST['quantity'];

    $imageName = basename($_FILES['image']['name']);
    $tempName = $_FILES['image']['tmp_name'];

    // Store uploaded images in a dedicated /images/ directory
    $uploadDir = realpath(__DIR__ . '/..') . '/images/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $uploadPath = $uploadDir . $imageName;

    $sql = "INSERT INTO books (title, author, isbn, image, quantity) 
            VALUES ('$title', '$author', '$isbn', '$imageName', '$quantity')";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Database Error: " . mysqli_error($conn));
    } else {
        move_uploaded_file($tempName, $uploadPath);
        echo "Book added successfully!";
    }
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