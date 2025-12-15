<?php
session_start();
require 'dbconnection.php';


if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'Technician') {
    header("Location: adminlogin.php");
    exit();
}



$appointmentId = $_POST['appointment_id'] ?? '';
$status = $_POST['status'] ?? '';
$repairNotes = trim($_POST['repair_notes'] ?? '');
$userId = $_SESSION['admin_id'];

if (!$appointmentId || !$status) {
    die("Missing data.");
}

// Get TechnicianID from session user
$stmt = $conn->prepare("SELECT TechnicianID FROM technician WHERE UserID = ?");
$stmt->bind_param("s", $userId);
$stmt->execute();
$stmt->bind_result($techId);
$stmt->fetch();
$stmt->close();

// Check that technician owns this appointment
$check = $conn->prepare("SELECT 1 FROM appointment WHERE AppointmentID = ? AND TechnicianID = ?");
$check->bind_param("ss", $appointmentId, $techId);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    die("You are not assigned to this appointment.");
}
$check->close();

// Update status and notes
$update = $conn->prepare("UPDATE appointment SET Status = ?, RepairNotes = ? WHERE AppointmentID = ?");
$update->bind_param("sss", $status, $repairNotes, $appointmentId);
$update->execute();
$update->close();

// Go back to dashboard


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointmentID = $_POST['appointment_id'] ?? '';
    $status = $_POST['status'] ?? '';
    $repairNotes = $_POST['repair_notes'] ?? '';

    if (!$appointmentID || !$status) {
        http_response_code(400);
        echo "Missing appointment ID or status.";
        exit();
    }

    // Update appointment status and notes
    $stmt = $conn->prepare("UPDATE appointment SET Status = ?, RepairNotes = ?, UpdatedAt = CURRENT_TIMESTAMP WHERE AppointmentID = ?");
    $stmt->bind_param("sss", $status, $repairNotes, $appointmentID);
    $stmt->execute();
    $stmt->close();

    // If status is set to 'Completed', check if technician is now free
    if ($status === 'Completed') {
        // Get TechnicianID for this appointment
        $techQuery = $conn->prepare("SELECT TechnicianID FROM appointment WHERE AppointmentID = ?");
        $techQuery->bind_param("s", $appointmentID);
        $techQuery->execute();
        $techResult = $techQuery->get_result();
        $techData = $techResult->fetch_assoc();
        $technicianID = $techData['TechnicianID'] ?? null;
        $techQuery->close();

        if ($technicianID) {
            // Check if technician has other 'In Progress' or 'Confirmed' appointments
            $checkStmt = $conn->prepare("SELECT COUNT(*) AS ActiveJobs FROM appointment WHERE TechnicianID = ? AND Status IN ('In Progress', 'Confirmed')");
            $checkStmt->bind_param("s", $technicianID);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();
            $activeJobs = $checkResult->fetch_assoc()['ActiveJobs'] ?? 0;
            $checkStmt->close();

            if ((int)$activeJobs === 0) {
                // Set technician status to 'Available'
                $updateTech = $conn->prepare("UPDATE technician SET AvailabilityStatus = 'Available', UpdatedAt = CURRENT_TIMESTAMP WHERE TechnicianID = ?");
                $updateTech->bind_param("s", $technicianID);
                $updateTech->execute();
                $updateTech->close();
            }
        }
    }

    echo "Appointment updated successfully.";
} else {
    http_response_code(405);
    echo "Method Not Allowed";
}
?>
'''