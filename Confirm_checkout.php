<?php
require 'dbconnection.php';
session_start();

if (!isset($_SESSION['customer_id']) || empty($_SESSION['cart'])) {
    header("Location: view_inventory.php");
    exit();
}

$cart = $_SESSION['cart'];
$customerId = $_SESSION['customer_id'];

$paymentMethodRaw = $_POST['payment_method'] ?? null;
if (!$paymentMethodRaw) {
    die("Payment method not selected.");
}

$paymentMethod = strtolower(trim($paymentMethodRaw));
switch ($paymentMethod) {
    case 'paypal':
        $paymentMethod = 'PayPal';
        break;
    case 'visa':
        $paymentMethod = 'Visa';
        break;
    case 'mastercard':
        $paymentMethod = 'MasterCard';
        break;
    default:
        die("Invalid payment method.");
}

// Delivery Info
$receiver_name = $_POST['receiver_name'] ?? '';
$receiver_phone = $_POST['phone_number'] ?? '';
$city = $_POST['city'] ?? '';
$township = $_POST['township'] ?? '';
$address = $_POST['address'] ?? '';
$delivery_fee = floatval($_POST['delivery_cost'] ?? 0);

$conn->begin_transaction();

try {
    // Insert into sales table
    $insertSales = $conn->prepare("INSERT INTO sales (CustomerID, TotalAmount, PaymentMethod) VALUES (?, 0, ?)");
    if (!$insertSales) throw new Exception("Prepare failed: " . $conn->error);
    $insertSales->bind_param("ss", $customerId, $paymentMethod);
    $insertSales->execute();
    $lastAutoID = $conn->insert_id;
    $insertSales->close();

    // Get generated SaleID
    $getSaleID = $conn->prepare("SELECT SaleID FROM sales WHERE AutoID = ?");
    $getSaleID->bind_param("i", $lastAutoID);
    $getSaleID->execute();
    $result = $getSaleID->get_result();
    if ($row = $result->fetch_assoc()) {
        $saleId = $row['SaleID'];
    } else {
        throw new Exception("Could not retrieve SaleID after insert.");
    }
    $getSaleID->close();

    $totalAmount = 0;

    // Sale details & stock update
    $detailStmt = $conn->prepare("INSERT INTO saledetails (SaleID, ProductID, Quantity, UnitPrice, Subtotal) VALUES (?, ?, ?, ?, ?)");
    if (!$detailStmt) throw new Exception("Prepare failed: " . $conn->error);

    foreach ($cart as $productId => $quantity) {
        $unitPrice = floatval($_POST['items'][$productId]['price'] ?? 0);

        if ($unitPrice <= 0) {
            $productQ = $conn->prepare("SELECT Price FROM inventory WHERE ProductID = ?");
            $productQ->bind_param("s", $productId);
            $productQ->execute();
            $res = $productQ->get_result();
            if ($row = $res->fetch_assoc()) {
                $unitPrice = $row['Price'];
            } else {
                throw new Exception("Product not found: $productId");
            }
            $productQ->close();
        }

        $subtotal = $unitPrice * $quantity;
        $totalAmount += $subtotal;

        $detailStmt->bind_param("ssidd", $saleId, $productId, $quantity, $unitPrice, $subtotal);
        $detailStmt->execute();

        $updateStock = $conn->prepare("UPDATE inventory SET StockQuantity = StockQuantity - ? WHERE ProductID = ?");
        $updateStock->bind_param("is", $quantity, $productId);
        $updateStock->execute();
        $updateStock->close();
    }
    $detailStmt->close();

    // Add delivery fee to total
    $grandTotal = $totalAmount + $delivery_fee;

    // Update total in sales
    $updateTotal = $conn->prepare("UPDATE sales SET TotalAmount = ? WHERE SaleID = ?");
    $updateTotal->bind_param("ds", $grandTotal, $saleId);
    $updateTotal->execute();
    $updateTotal->close();

    // Insert into delivery table
    $deliveryStatus = 'Pending';
    $insertDelivery = $conn->prepare("INSERT INTO delivery (SaleID, CustomerID, ReceiverName, PhoneNumber, City, Township, AddressLine, DeliveryCost) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$insertDelivery->bind_param("sssssssd", $saleId, $customerId, $receiver_name, $receiver_phone, $city, $township, $address, $delivery_fee);

    
    $insertDelivery->execute();
    $insertDelivery->close();

    // Insert into payment table
    $insertPayment = $conn->prepare("INSERT INTO payment (SaleID, PaymentAmount, PaymentMethod, PaymentStatus) VALUES (?, ?, ?, 'Pending')");
    if (!$insertPayment) throw new Exception("Prepare failed: " . $conn->error);
    $insertPayment->bind_param("sds", $saleId, $grandTotal, $paymentMethod);
    $insertPayment->execute();
    $insertPayment->close();

    $conn->commit();
    unset($_SESSION['cart']);

    header("Location: order_success.php?sale_id=" . urlencode($saleId));
    exit();

} catch (Exception $e) {
    $conn->rollback();
    echo "<h2 style='color:red;'>Transaction Failed</h2>";
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
