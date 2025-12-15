<?php
session_start();
require 'dbconnection.php';

if (!isset($_SESSION['admin_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: adminlogin.php");
    exit();
}

if (isset($_POST['UserID'])) {
    $userID = $_POST['UserID'];

    // 1. Delete technician if exists
    $deleteTech = $conn->prepare("DELETE FROM technician WHERE UserID = ?");
    $deleteTech->bind_param("s", $userID);
    $deleteTech->execute();
    $deleteTech->close();

    // 2. Delete user
    $stmt = $conn->prepare("DELETE FROM users WHERE UserID = ?");
    $stmt->bind_param("s", $userID);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_staff.php?msg=User+deleted");
    exit();
} else {
    header("Location: admin_users.php?error=Invalid+request");
    exit();
}
?>
