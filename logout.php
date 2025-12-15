<?php
session_start();

// Clear admin-specific session variables
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_email']);
unset($_SESSION['admin_image']);
unset($_SESSION['role']);

// Optionally clear all session data (if no other user types are logged in)
session_destroy();

// Redirect back to login page
header("Location: adminlogin.php");
exit();
?>
