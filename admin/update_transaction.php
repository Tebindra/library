<?php
session_start();
include("../db.php");

// Auth check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../image/login.php");
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../image/dashboard.php");
    exit();
}

// Get and validate transaction ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view_transactions.php?error=Invalid transaction ID");
    exit();
}

$transaction_id = (int)$_GET['id'];

if ($transaction_id <= 0) {
    header("Location: view_transactions.php?error=Invalid transaction ID");
    exit();
}

// Check if transaction exists
$sql_check = "SELECT * FROM transactions WHERE id = ?";
$stmt_check = mysqli_prepare($conn, $sql_check);
if (!$stmt_check) {
    header("Location: view_transactions.php?error=Database error");
    exit();
}
mysqli_stmt_bind_param($stmt_check, "i", $transaction_id);
mysqli_stmt_execute($stmt_check);
$result_check = mysqli_stmt_get_result($stmt_check);

if (mysqli_num_rows($result_check) == 0) {
    mysqli_stmt_close($stmt_check);
    header("Location: view_transactions.php?error=Transaction not found");
    exit();
}

$transaction = mysqli_fetch_assoc($result_check);
mysqli_stmt_close($stmt_check);

// Handle form submit
if (isset($_POST['submit'])) {
    $return_date = trim($_POST['return_date']);

    // Validate return date
    if (empty($return_date)) {
        $error = "Return date is required.";
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $return_date)) {
        $error = "Invalid date format. Use YYYY-MM-DD.";
    } else {
        $date_obj = DateTime::createFromFormat('Y-m-d', $return_date);
        if (!$date_obj || $date_obj->format('Y-m-d') !== $return_date) {
            $error = "Invalid date.";
        } else {
            // Check if return date is not before issue date
            $issue_date = $transaction['issue_date'];
            if ($return_date < $issue_date) {
                $error = "Return date cannot be before issue date.";
            }
        }
    }

    if (!isset($error)) {
        $sql = "UPDATE transactions SET return_date = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            header("Location: view_transactions.php?error=Database error");
            exit();
        }
        mysqli_stmt_bind_param($stmt, "si", $return_date, $transaction_id);
        $result = mysqli_stmt_execute($stmt);

        if ($result) {
            mysqli_stmt_close($stmt);
            header("Location: view_transactions.php?success=Transaction updated successfully");
            exit();
        } else {
            $error = "Failed to update transaction: " . mysqli_stmt_error($stmt);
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
    <title>Update Transaction</title>
    <link rel="stylesheet" href="../image/style.css">
    <style>
        .form-container {
            max-width: 400px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
        input[type="date"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <?php include "../image/heading.php"; ?>

    <div class="form-container">
        <h2>Update Return Date</h2>

        <?php if (isset($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <label for="return_date">Return Date:</label>
            <input type="date" id="return_date" name="return_date" value="<?php echo htmlspecialchars($transaction['return_date'] ?? ''); ?>" required>
            <br><br>
            <input type="submit" name="submit" value="Update">
        </form>
    </div>

</body>
</html>