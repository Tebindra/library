<?php
session_start();
include("../db.php");

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../dashboard.php");
    exit();
}

// Fetch transactions
$sql = "SELECT * FROM transactions";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Transactions</title>
    <style>
        .admin-navbar {
            width: 200px;
            background: green;
            padding: 20px;
        }

        .admin-navbar ul {
            list-style: none;
            padding: 0;
        }

        .admin-navbar ul li {
            margin: 10px 0;
        }

        .admin-navbar ul li a {
            color: white;
            text-decoration: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        .update {
            background: green;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
        }

        .delete {
            background: red;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="admin-navbar">
    <ul>
        <li><a href="view_transactions.php">View Transactions</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</div>

<h2>Transactions</h2>

<table>
    <thead>
        <tr>
            <th>User ID</th>
            <th>Book ID</th>
            <th>Issue Date</th>
            <th>Return Date</th>
            <th>Status</th>
            <th>Update</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['user_id']; ?></td>
            <td><?php echo $row['book_id']; ?></td>
            <td><?php echo $row['issue_date']; ?></td>
            <td><?php echo $row['return_date']; ?></td>
            <td><?php echo $row['status']; ?></td>

            <td>
                <a class="update" href="update_transaction.php?id=<?php echo $row['id']; ?>">Update</a>
            </td>

            <td>
                <a class="delete" href="delete_transaction.php?id=<?php echo $row['id']; ?>">Delete</a>
            </td>
        </tr>
    <?php } ?>

    </tbody>
</table>

</body>
</html>