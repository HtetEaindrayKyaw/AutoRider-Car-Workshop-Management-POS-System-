<?php
session_start();
require 'dbconnection.php';
require 'sent_email.php'; // 👈 The file with sendNotificationEmail()

require_once 'PHPMailer-master/src/Exception.php';
require_once 'PHPMailer-master/src/PHPMailer.php';
require_once 'PHPMailer-master/src/SMTP.php';


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['appointment_id'])) {
    $appointmentId = $_POST['appointment_id'];

    // 1. Update the appointment status
    $update = $conn->prepare("UPDATE appointment SET Status = 'Completed' WHERE AppointmentID = ?");
    $update->bind_param("s", $appointmentId);
    $update->execute();

    // 2. Get the CustomerID from the appointment
    $getCustomer = $conn->prepare("SELECT CustomerID FROM appointment WHERE AppointmentID = ?");
    $getCustomer->bind_param("s", $appointmentId);
    $getCustomer->execute();
    $getResult = $getCustomer->get_result();
    $customerRow = $getResult->fetch_assoc();
    $customerId = $customerRow['CustomerID'] ?? null;

    // 3. Insert notification (only if CustomerID was found)
    if ($customerId) {
    // Fetch full customer info for email
    $stmt = $conn->prepare("SELECT CONCAT(FirstName, ' ', LastName) AS CustomerName, Email FROM customer WHERE CustomerID = ?");
    $stmt->bind_param("s", $customerId);
    $stmt->execute();
    $res = $stmt->get_result();
    $customer = $res->fetch_assoc();

    // Insert notification
    $message = "Your car service appointment has been marked as completed. Thank you for choosing us!";
    $insertNotif = $conn->prepare("
        INSERT INTO notifications (CustomerID, Message, NotificationType, Status, SentAt)
        VALUES (?, ?, 'Appointment', 'Unread', NOW())
    ");
    $insertNotif->bind_param("ss", $customerId, $message);
    $insertNotif->execute();

    // Prepare and send email
    $subject = "Your Appointment is Completed";
    $body = "Dear {$customer['CustomerName']},\n\nYour car service appointment (ID: $appointmentId) has been successfully completed.\n\nThank you for choosing Fair Wind Auto!";
    
    if (!sendNotificationEmail($customer['Email'], $subject, $body)) {
        error_log("❌ Failed to send email to: {$customer['Email']}");
    }
}


    // Optional: redirect back or show success
    header("Location: View_appointment_admin.php?success=completed");
    exit();
}
?>
