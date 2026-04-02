<?php
session_start();
include "db.php"; // database connection

// Redirect if already logged in
if (isset($_SESSION['users_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Validation
    if (empty($email) || empty($password)) {
        $error_message = "Email and password are required!";
    } else {
        // SQL injection prevention
        $email = mysqli_real_escape_string($conn, $email);
        
        $query = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            
            // Password verification
            if ($row['password'] === $password) {
                $_SESSION['users_id'] = $row['id'];
                $_SESSION['role'] = $row['role'];

                // Role-based redirect
                if ($row['role'] == 'admin') {
                    header("Location: admin/dashboard.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit();
            } else {
                $error_message = "Invalid email or password!";
            }
        } else {
            $error_message = "Invalid email or password!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "heading.php"; ?>
    
    <div class="register">
        <h2>Login</h2>
        
        <?php if (!empty($error_message)): ?>
            <p style="color: red; margin-bottom: 15px;"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>
        
        <form action="login.php" method="post">
            <input type="email" name="email" placeholder="Enter Your Email" required><br>
            <input type="password" name="password" placeholder="Enter Your Password" required><br>
            <button type="submit">Login</button>
        </form>
        
        <p style="margin-top: 15px;">Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>