<?php
require 'dbconnection.php';
require 'sent_email.php'; // PHPMailer function

if (!isset($_GET['id'])) {
    die("Appointment ID missing.");
}

$appointmentId = $_GET['id'];

// Fetch appointment and customer info
$sql = "
    SELECT 
        a.AppointmentDate,
        a.AppointmentTime,
        c.FirstName,
        c.Email
    FROM appointment a
    JOIN customer c ON a.CustomerID = c.CustomerID
    WHERE a.AppointmentID = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $appointmentId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Appointment not found.");
}

$row = $result->fetch_assoc();
$name = $row['FirstName'];
$email = $row['Email'];
$date = $row['AppointmentDate'];
$time = $row['AppointmentTime'];

$subject = "📅 Appointment Reminder - AutoRider";
$body = "Dear $name,\n\nThis is a friendly reminder that you have an appointment scheduled for $date at $time.\n\nWe look forward to seeing you!\n\nAutoRider";

if (sendNotificationEmail($email, $subject, $body)) {
    echo "<script>alert('Reminder email sent successfully.'); window.location.href='view_appointment_admin.php';</script>";
} else {
    echo "<script>alert('Failed to send email.'); window.location.href='view_appointment_admin.php';</script>";
}
