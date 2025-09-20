<?php
session_start();

function checkAdminSession()
{
    // Check if user is not logged in or not an admin
    if (!isset($_SESSION['User_ID']) || !isset($_SESSION['Role']) || strtolower($_SESSION['Role']) !== 'admin') {
        // Store the requested URL for redirect after login
        $_SESSION['redirect_url'] = $_SERVER['PHP_SELF'];
        header("Location: LogIn.php");
        exit();
    }
}
