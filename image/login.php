<?php
include "db.php";
session_start();
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Basic validation
    if ($email === '' || $password === '') {
        header('Location: login.php');
        exit();
    }

    $email = mysqli_real_escape_string($conn, $email);
    // Update table name if your users table is not 'user'
    // For example, 'users' is common.
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            if ($row['password'] === $password) {
                $_SESSION['users_id'] = $row['id'];
                $_SESSION['role'] = $row['role'];
                header('Location: dashboard.php');
                exit();
            } else {
                header('Location: login.php');
                exit();
            }
        } else {
            header('Location: login.php');
            exit();
        }
    } else {
        echo 'Database error: ' . mysqli_error($conn);
        exit();
    }
}
?>
<!DOCTYPE html>
<html>

     <?php 
    include "heading.php";
     ?>
<body >
    <div class="register">
        <form action="login.php" method="post">
            <input type="email"name="email" placeholder="Enter Your Email"><br>
            <input type="password" name="password" placeholder="Enter Your Password"><br>
            <button type="submit">sign up</button>
        </form>
    </div>
</body>
</html>