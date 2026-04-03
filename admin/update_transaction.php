<?php
session_start();
include("../db.php");

// Auth check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../dashboard.php");
    exit();
}

// Get transaction ID
if (!isset($_GET['id'])) {
    die("Invalid request");
}

$transaction_id = $_GET['id'];

// Handle form submit
if (isset($_POST['submit'])) {
    $return_date = $_POST['return_date'];

    $sql = "UPDATE transactions 
            SET return_date = '$return_date' 
            WHERE id = '$transaction_id'";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: view_transactions.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Transaction</title>
</head>
<body>

<h2>Update Return Date</h2>

<form method="POST">
    <input type="text" name="return_date" placeholder="YYYY-MM-DD" required>
    <br><br>
    <input type="submit" name="submit" value="Update">
</form>

</body>
</html>