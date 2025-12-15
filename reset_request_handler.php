<?php
require 'dbconnection.php';
require 'sent_email.php'; // Your existing email function

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);

    // Check if customer exists
    $stmt = $conn->prepare("SELECT CustomerID, FirstName FROM Customer WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $customer = $result->fetch_assoc();

    if ($customer) {
        $token = bin2hex(random_bytes(32)); // ✅ Only ONCE

// Store in DB
$stmt = $conn->prepare("UPDATE customer SET ResetToken = ?, TokenExpiry = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE Email = ?");
$stmt->bind_param("ss", $token, $email);
$stmt->execute();

// Send email
$link = "http://localhost:8080/Test_Tai/reset_password.php?token=" . $token;
$subject = "Reset Your Password";
$body = "Hi {$customer['FirstName']},\n\nClick the link below to reset your password:\n$link\n\nThis link will expire in 1 hour.";



        if (sendNotificationEmail($email, $subject, $body)) {
            echo "✅ Reset link sent to your email.";
        } else {
            echo "❌ Failed to send email.";
        }
    } else {
        echo "❌ No customer found with that email.";
    }
}
?>
