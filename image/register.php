<?php
session_start();
$dbFile = __DIR__ . '/db.php';
if (!file_exists($dbFile)) {
    die('Database config file not found');
}
include $dbFile; // database connection

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    $role = $_POST['role'] ?? 'user';

    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format!";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters!";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match!";
    } else {
        // Check if email already exists using prepared statement
        $check_query = "SELECT id FROM users WHERE email = ?";
        $check_stmt = mysqli_prepare($conn, $check_query);
        if (!$check_stmt) {
            $error_message = "Database error. Please try again.";
        } else {
            mysqli_stmt_bind_param($check_stmt, "s", $email);
            mysqli_stmt_execute($check_stmt);
            mysqli_stmt_store_result($check_stmt);
            
            if (mysqli_stmt_num_rows($check_stmt) > 0) {
                mysqli_stmt_close($check_stmt);
                $error_message = "Email already registered!";
            } else {
                mysqli_stmt_close($check_stmt);
                
                // Insert new user with prepared statement
                $password_hashed = password_hash($password, PASSWORD_DEFAULT);
                $insert_query = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
                $insert_stmt = mysqli_prepare($conn, $insert_query);
                
                if (!$insert_stmt) {
                    $error_message = "Database error. Please try again.";
                } else {
                    mysqli_stmt_bind_param($insert_stmt, "ssss", $name, $email, $password_hashed, $role);
                    
                    if (mysqli_stmt_execute($insert_stmt)) {
                        mysqli_stmt_close($insert_stmt);
                        $success_message = "Registration successful! Redirecting to login...";
                        header("refresh:2; url=login.php");
                    } else {
                        $error_message = "Database error: " . mysqli_stmt_error($insert_stmt);
                        mysqli_stmt_close($insert_stmt);
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "heading.php"; ?>
    
    <div class="register">
        <h2>Register</h2>
        
        <?php if (!empty($error_message)): ?>
            <p style="color: red; margin-bottom: 15px;"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>
        
        <?php if (!empty($success_message)): ?>
            <p style="color: green; margin-bottom: 15px;"><?php echo htmlspecialchars($success_message); ?></p>
        <?php endif; ?>
        
        <form action="register.php" method="post">
            <input type="text" name="name" placeholder="Enter your full name" required><br>
            <input type="email" name="email" placeholder="Enter your email" required><br>
            <input type="password" name="password" placeholder="Enter password (min 6 chars)" required><br>
            <input type="password" name="confirm_password" placeholder="Confirm password" required><br>
            
            <label for="role">Select Role:</label>
            <select name="role" id="role" required>
                <option value="user" selected>User</option>
                <option value="admin">Admin</option>
            </select><br>
            
            <button type="submit">Register</button>
        </form>
        
        <p style="margin-top: 15px;">Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>