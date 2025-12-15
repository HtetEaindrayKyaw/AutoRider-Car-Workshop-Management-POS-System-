<?php
session_start();

// Unset only customer-related session variables
unset($_SESSION['customer_id']);
unset($_SESSION['customer_name']);
unset($_SESSION['customer_email']);
unset($_SESSION['customer_image']);

// Optionally, unset a customer-only login success flag
unset($_SESSION['login_success']);

// Redirect to login page or homepage
header("Location: Cus_login.php");
exit();
?>
