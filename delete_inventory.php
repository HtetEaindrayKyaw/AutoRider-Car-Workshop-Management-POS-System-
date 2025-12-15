<?php
// delete_inventory.php
require 'dbconnection.php';
session_start();

// Security check
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Validate ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error_message'] = "Invalid product ID.";
    header("Location: manage_inventory.php");
    exit();
}

$productID = $conn->real_escape_string($_GET['id']);

// Optional: Delete product image from file system
$imageResult = $conn->query("SELECT ProductImage FROM inventory WHERE ProductID = '$productID'");
if ($imageResult && $imageRow = $imageResult->fetch_assoc()) {
    $imagePath = 'uploads/products/' . $imageRow['ProductImage'];
    if (!empty($imageRow['ProductImage']) && file_exists($imagePath)) {
        unlink($imagePath); // Delete image file
    }
}

// Delete from inventory
$deleteStmt = $conn->prepare("DELETE FROM inventory WHERE ProductID = ?");
$deleteStmt->bind_param("s", $productID);

if ($deleteStmt->execute()) {
    $_SESSION['success_message'] = "Product deleted successfully.";
} else {
    $_SESSION['error_message'] = "Failed to delete product: " . $conn->error;
}

$deleteStmt->close();
header("Location: manage_inventory.php");
exit();
?>
