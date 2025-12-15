<?php
require_once 'send_email.php';

$to = 'test@example.com';  // Change this to any valid email in Mailtrap
$subject = '🚗 Test Email from Fair Wind Auto';
$body = "Hello!\n\nThis is a test email from your PHPMailer setup using Mailtrap.";

if (sendNotificationEmail($to, $subject, $body)) {
    echo "✅ Test email sent successfully! Check your Mailtrap inbox.";
} else {
    echo "❌ Failed to send test email. Check logs for details.";
}
?>
