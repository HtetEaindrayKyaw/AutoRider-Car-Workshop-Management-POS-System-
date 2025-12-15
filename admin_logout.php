<?php
session_start();
$_SESSION['logout_success'] = "You have been logged out successfully.";
session_unset(); // clear other session vars but keep logout_success
session_destroy();

header("Location: adminlogin.php");
exit();
?>
