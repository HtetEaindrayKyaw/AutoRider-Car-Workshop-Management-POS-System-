<?php
ob_start(); // Prevent whitespace at top of response
session_start();
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once 'dbconnection.php';

// ✅ 1. Validate input
if (!isset($_POST['AppointmentID']) || !isset($_SESSION['customer_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

$appointmentID = $_POST['AppointmentID'];
$customerID = $_SESSION['customer_id'];

// ✅ 2. Get appointment & validate ownership
$query = "SELECT AppointmentDate, AppointmentTime FROM appointment WHERE AppointmentID = ? AND CustomerID = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $appointmentID, $customerID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized or appointment not found']);
    exit;
}

$appointment = $result->fetch_assoc();
$apptDateTime = new DateTime($appointment['AppointmentDate'] . ' ' . $appointment['AppointmentTime']);
$now = new DateTime();

// ✅ 3. Time restriction: only cancel before appointment time
if ($now >= $apptDateTime) {
    http_response_code(403);
    echo json_encode(['error' => 'Cannot cancel after appointment time has passed']);
    exit;
}

// ✅ 4. Update appointment: cancel + track user
$update = $conn->prepare("
    UPDATE appointment 
    SET Status = 'Cancelled', 
        UpdatedAt = NOW(),
        UpdatedBy = ?, 
        UpdatedByRole = 'Customer'
    WHERE AppointmentID = ?
");
$update->bind_param("ss", $customerID, $appointmentID);
$update->execute();

if ($update->affected_rows === 1) {
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to cancel appointment']);
}

// ✅ Fallback: if nothing echoed (extra safety)
if (ob_get_length() == 0) {
    echo json_encode(['error' => 'No output generated']);
}
?>
