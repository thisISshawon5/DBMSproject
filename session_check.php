<?php
session_start();
// Check if user is not logged in
if (!isset($_SESSION['user_id'])) {
    // Store the requested URL for redirect after login
    $_SESSION['redirect_url'] = $_SERVER['PHP_SELF'];

    // Redirect to login page
    header("Location: LogIn.php");
    exit();
}