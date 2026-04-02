<?php
session_start();
include "db.php";
echo "welcome to dashboard";
if(isset($_SESSION['users_id'])){
    $user_id = $_SESSION['users_id'];
}
else{
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    <a href="logout.php?user_id=<?php
     echo $user_id ?>">Logout
    </a>
</body>
</html>