<?php
require 'dbconnection.php';
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['admin_id'])) {
  http_response_code(401);
  echo "Unauthorized";
  exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo "Method Not Allowed";
  exit();
}

$TechnicianID = $_POST['TechnicianID'] ?? '';
$FirstName = $_POST['FirstName'] ?? '';
$LastName = $_POST['LastName'] ?? '';
$Email = $_POST['Email'] ?? '';
$PhoneNumber = $_POST['PhoneNumber'] ?? '';
$Specialization = $_POST['Specialization'] ?? '';

if (!$TechnicianID || !$FirstName || !$LastName || !$Email) {
  http_response_code(400);
  echo "Missing required fields.";
  exit();
}

$stmt = $conn->prepare("UPDATE technician SET FirstName = ?, LastName = ?, Email = ?, PhoneNumber = ?, Specialization = ?, UpdatedAt = CURRENT_TIMESTAMP WHERE TechnicianID = ?");
$stmt->bind_param("ssssss", $FirstName, $LastName, $Email, $PhoneNumber, $Specialization, $TechnicianID);

if ($stmt->execute()) {
  echo "Technician updated successfully.";
} else {
  http_response_code(500);
  echo "Failed to update technician.";
}
$stmt->close();
