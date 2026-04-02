<?php
session_start();

// Destroy session
session_destroy();

// Clear session data
$_SESSION = array();

// Redirect to login
header("Location: login.php");
exit();
?>