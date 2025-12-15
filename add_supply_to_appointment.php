<?php
require 'dbconnection.php';
session_start();

// ✅ Check login
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'Technician') {
    header("Location: adminlogin.php");
    exit();
}

// ✅ Get POST data
$appointmentId = $_POST['appointment_id'] ?? null;
$productId = $_POST['product_id'] ?? null;
$technicianId = $_POST['technician_id'] ?? null;
$quantity = intval($_POST['quantity'] ?? 0);

// ✅ Basic validation
if (!$appointmentId || !$productId || !$technicianId || $quantity <= 0) {
    die("Invalid input.");
}

// ✅ Check stock
$checkStock = $conn->prepare("SELECT StockQuantity FROM inventory WHERE ProductID = ?");
$checkStock->bind_param("s", $productId);
$checkStock->execute();
$checkStock->bind_result($stockQty);
$checkStock->fetch();
$checkStock->close();

if ($stockQty < $quantity) {
    die("Not enough stock available. Only $stockQty left.");
}

// ✅ Insert supply usage
$insert = $conn->prepare("INSERT INTO appointment_supplies (AppointmentID, ProductID, TechnicianID, QuantityUsed) VALUES (?, ?, ?, ?)");
$insert->bind_param("sssi", $appointmentId, $productId, $technicianId, $quantity);
$insert->execute();
$insert->close();

// ✅ Deduct stock
$updateStock = $conn->prepare("UPDATE inventory SET StockQuantity = StockQuantity - ? WHERE ProductID = ?");
$updateStock->bind_param("is", $quantity, $productId);
$updateStock->execute();
$updateStock->close();

// ✅ Redirect back to appointment
header("Location: technician_appointment_details.php?id=$appointmentId");
exit();
