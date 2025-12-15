<?php
require 'dbconnection.php';

$token = $_POST['token'] ?? '';
$newPassword = $_POST['new_password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

if ($newPassword !== $confirmPassword) {
    exit("Passwords do not match.");
}

$stmt = $conn->prepare("SELECT CustomerID FROM PasswordResetTokens WHERE Token = ? AND ExpiresAt > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows != 1) {
    exit("Invalid or expired token.");
}

$user = $result->fetch_assoc();
$customerId = $user['CustomerID'];
$hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

$stmt = $conn->prepare("UPDATE Customer SET PasswordHash = ? WHERE CustomerID = ?");
$stmt->bind_param("si", $hashedPassword, $customerId);
$stmt->execute();

$stmt = $conn->prepare("DELETE FROM PasswordResetTokens WHERE CustomerID = ?");
$stmt->bind_param("i", $customerId);
$stmt->execute();

echo "Password successfully reset.";
?>
