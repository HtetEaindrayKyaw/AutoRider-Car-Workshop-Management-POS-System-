<?php
require 'dbconnection.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
  header("Location: adminlogin.php");
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['technician_assignments'])) {
  foreach ($_POST['technician_assignments'] as $appointmentId => $technicianId) {
    $appointmentId = intval($appointmentId);
    $technicianId = $technicianId ? intval($technicianId) : null;

    if ($technicianId) {
      $stmt = $conn->prepare("UPDATE appointment SET TechnicianID = ? WHERE AppointmentID = ?");
      $stmt->bind_param("ii", $technicianId, $appointmentId);
    } else {
      $stmt = $conn->prepare("UPDATE appointment SET TechnicianID = NULL WHERE AppointmentID = ?");
      $stmt->bind_param("i", $appointmentId);
    }

    $stmt->execute();
    $stmt->close();
  }
}

header("Location: view_appointment_admin.php");
exit();
