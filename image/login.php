<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
$dbFile = __DIR__ . '/db.php';
if (!file_exists($dbFile)) {
    die('Database config file not found');
}
include $dbFile; // database connection

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'] ?? '';
    if ($role === 'admin') {
        header("Location: ../admin/dashboard.php");
        exit();
    } elseif ($role === 'user') {
        header("Location: dashboard.php");
        exit();
    }
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Validation
    if (empty($email) || empty($password)) {
        $error_message = "Email and password are required!";
    } else {
        // Use prepared statement for SQL injection prevention
        $query = "SELECT * FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        if (!$stmt) {
            $error_message = "Database error. Please try again.";
        } else {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                
                // Password verification
                if (password_verify($password, $row['password'])) {
                    // Set session variables
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['role'] = $row['role'];

                    // Role-based redirect
                    if ($row['role'] == 'admin') {
                        header("Location: ../admin/dashboard.php");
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
            mysqli_stmt_close($stmt);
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