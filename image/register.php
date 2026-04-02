<?php
session_start();
include "db.php"; // database connection

// Redirect if already logged in
if (isset($_SESSION['users_id'])) {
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
        // Check if email already exists
        $email_escaped = mysqli_real_escape_string($conn, $email);
        $check_query = "SELECT id FROM users WHERE email = '$email_escaped'";
        $check_result = mysqli_query($conn, $check_query);

        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error_message = "Email already registered!";
        } else {
            // Insert new user with SQL injection prevention
            $name_escaped = mysqli_real_escape_string($conn, $name);
            $password_escaped = mysqli_real_escape_string($conn, $password);
            $role_escaped = mysqli_real_escape_string($conn, $role);

            $insert_query = "INSERT INTO users (name, email, password, role) 
                            VALUES ('$name_escaped', '$email_escaped', '$password_escaped', '$role_escaped')";
            
            if (mysqli_query($conn, $insert_query)) {
                $success_message = "Registration successful! Redirecting to login...";
                header("refresh:2; url=login.php");
            } else {
                $error_message = "Database error: " . mysqli_error($conn);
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
<!DOCTYPE html>
<html>
    <?php 
    include "heading.php";
     ?>
<body >
    <div class="register">
        <form action="register.php" method="post">
            <input type="text" name="name" placeholder="Enter Your Name"><br>
            <input type="email"name="email" placeholder="Enter Your Email"><br>
            <input type="password" name="password" placeholder="Enter Your Password"><br>
            <input type="text" name="role" value="user" hidden><br>
            <button type="submit">sign up</button>
        </form>
    </div>

</body>
</html>