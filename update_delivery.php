<?php
// update_delivery.php
require 'dbconnection.php';
session_start();

if (!isset($_SESSION['admin_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manage_orders.php");
    exit();
}

$saleId = $_POST['sale_id'];
$newStatus = $_POST['delivery_status'];

$stmt = $conn->prepare("UPDATE sales SET DeliveryStatus = ? WHERE SaleID = ?");
$stmt->bind_param("si", $newStatus, $saleId);
$stmt->execute();
$stmt->close();

header("Location: manage_orders.php");
exit();
