<?php
include("auth_check.php");
include("../db.php");

$sql = "SELECT * FROM books";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Books</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border-bottom: 2px solid gray;
            padding: 10px;
            text-align: center;
        }

        td {
            background-color: #f2f2f2;
        }

        img {
            width: 80px;
            height: auto;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Library Books</h2>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>ISBN</th>
            <th>Image</th>
            <th>Quantity</th>
        </tr>
    </thead>

    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['author']; ?></td>
                <td><?php echo $row['isbn']; ?></td>
                <td>
                    <img src="../images/<?php echo $row['image']; ?>" alt="Book Image">
                </td>
                <td><?php echo $row['quantity']; ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>