<?php
// Start session safely
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Unset all session variables
$_SESSION = [];

// Destroy the session completely
session_destroy();

// Redirect to home page or login page
header("Location: index.php");
exit();
?>
