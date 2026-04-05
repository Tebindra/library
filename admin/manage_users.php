<?php
session_start();
include("../db.php");

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../image/login.php");
    exit();
}

// Only admin can access
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../image/dashboard.php");
    exit();
}

// Fetch users (excluding current admin)
$current_admin_id = $_SESSION['user_id'];
$sql = "SELECT id, name, email, role FROM users WHERE id != ? ORDER BY role DESC, name ASC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $current_admin_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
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
            <a href="manage_users.php">Users</a>
            <a href="../image/logout.php">Logout</a>
        </nav>
    </div>
</header>

<div class="container">
    <div style="background: white; padding: 30px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
        <h1 style="color: #2c3e50; margin-bottom: 5px;">👥 Manage Users</h1>
        <p style="color: #7f8c8d; margin: 0;">Total: <?php echo count($users); ?> users in system</p>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-message"><?php echo htmlspecialchars($_GET['success']); ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <?php if (count($users) > 0) { ?>
        <div class="dashboard-content">
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['id']); ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <span style="display: inline-block; padding: 5px 12px; background: <?php echo ($user['role'] === 'admin') ? '#ffe5e5' : '#e5ffe5'; ?>; color: <?php echo ($user['role'] === 'admin') ? '#c0392b' : '#27ae60'; ?>; border-radius: 4px; font-weight: bold; font-size: 13px;">
                                        <?php echo strtoupper($user['role']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="btn-delete" style="display: inline-block; padding: 8px 16px; background: #e74c3c; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; transition: all 0.3s ease;" onclick="return confirm('Are you sure you want to delete <?php echo htmlspecialchars($user['name']); ?>? This action cannot be undone.');" onmouseover="this.style.background='#c0392b'" onmouseout="this.style.background='#e74c3c'">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php } else { ?>
        <div class="dashboard-content" style="text-align: center; padding: 60px 20px;">
            <p style="color: #7f8c8d; font-size: 18px;">No users in the system (excluding yourself).</p>
        </div>
    <?php } ?>
</div>

<footer>
    <p>Library Management System</p>
</footer>

</body>
</html>