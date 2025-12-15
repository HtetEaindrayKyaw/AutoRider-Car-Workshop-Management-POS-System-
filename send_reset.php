<?php
require 'dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT CustomerID FROM Customer WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $customerId = $user['CustomerID'];

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+30 minutes'));

        $stmt = $conn->prepare("INSERT INTO PasswordResetTokens (CustomerID, Token, ExpiresAt) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $customerId, $token, $expires);
        $stmt->execute();

        $resetLink = "http://yourdomain.com/reset_password.php?token=$token";

        // DEV MODE ONLY: Output reset link directly
        echo "Reset link (for testing): <a href='$resetLink'>$resetLink</a>";
    } else {
        echo "Email not found.";
    }
}
?>
