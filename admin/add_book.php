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

    $uploadDir = "../images/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $uploadPath = $uploadDir . $imageName;

    $sql = "INSERT INTO books (title, author, isbn, image, quantity) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $title, $author, $isbn, $imageName, $quantity);
    $result = mysqli_stmt_execute($stmt);

    if ($result) {
        if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
            if (move_uploaded_file($tempName, $uploadPath)) {
                echo "Book added successfully!";
            } else {
                echo "Failed to upload image.";
            }
        } else {
            echo "File upload error: " . $_FILES['image']['error'];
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