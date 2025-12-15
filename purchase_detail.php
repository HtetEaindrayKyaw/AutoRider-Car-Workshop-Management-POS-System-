<?php
require 'dbconnection.php';

$purchaseID = $_GET['id'] ?? '';

// Validate purchaseID format (e.g. 'Pur_0002')
if (!preg_match('/^Pur_\d+$/', $purchaseID)) {
    die("Invalid purchase ID");
}

// Get purchase info
$stmt = $conn->prepare("SELECT p.*, s.SupplierName FROM purchase p JOIN supplier s ON p.SupplierID = s.SupplierID WHERE p.PurchaseID = ?");
$stmt->bind_param("s", $purchaseID);
$stmt->execute();
$purchase = $stmt->get_result()->fetch_assoc();

if (!$purchase) {
    die("Purchase not found");
}

// Get product details
$detailsStmt = $conn->prepare("SELECT i.ProductName, pd.Quantity, pd.CostPrice FROM purchasedetails pd JOIN inventory i ON pd.ProductID = i.ProductID WHERE pd.PurchaseID = ?");
$detailsStmt->bind_param("s", $purchaseID);
$detailsStmt->execute();
$details = $detailsStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Purchase Details</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @media print {
      .no-print { display: none; }
    }
  </style>
</head>
<body class="bg-gray-100 p-8 text-gray-800">
  <div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold">Purchase Invoice #<?= htmlspecialchars($purchase['InvoiceNumber']) ?></h1>
      <button onclick="window.print()" class="no-print bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Print</button>
    </div>
    <div class="mb-4">
      <p><strong>Supplier:</strong> <?= htmlspecialchars($purchase['SupplierName']) ?></p>
      <p><strong>Date:</strong> <?= htmlspecialchars($purchase['PurchaseDate']) ?></p>
      <p><strong>Status:</strong> <?= htmlspecialchars($purchase['Status']) ?></p>
    </div>
    <table class="w-full table-auto text-sm border">
      <thead class="bg-gray-100">
        <tr>
          <th class="p-2 border">Product Name</th>
          <th class="p-2 border">Quantity</th>
          <th class="p-2 border">Cost Price</th>
          <th class="p-2 border">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php $grandTotal = 0; ?>
        <?php while($row = $details->fetch_assoc()): ?>
          <?php $subtotal = $row['Quantity'] * $row['CostPrice']; $grandTotal += $subtotal; ?>
          <tr>
            <td class="p-2 border"><?= htmlspecialchars($row['ProductName']) ?></td>
            <td class="p-2 border text-center"><?= $row['Quantity'] ?></td>
            <td class="p-2 border text-right">$<?= number_format($row['CostPrice'], 2) ?></td>
            <td class="p-2 border text-right">$<?= number_format($subtotal, 2) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="3" class="p-2 text-right font-bold border">Total</td>
          <td class="p-2 text-right font-bold border">$<?= number_format($grandTotal, 2) ?></td>
        </tr>
      </tfoot>
    </table>
  </div>
</body>
</html>
