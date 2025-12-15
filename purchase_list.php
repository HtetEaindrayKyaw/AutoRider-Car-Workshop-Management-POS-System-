<?php
// purchase_list.php
require 'dbconnection.php';
session_start();

// Handle status update
if (isset($_GET['mark_received'])) {
    $purchaseID = $conn->real_escape_string($_GET['mark_received']);

    $statusCheck = $conn->query("SELECT Status FROM purchase WHERE PurchaseID = '$purchaseID'")->fetch_assoc();

    if ($statusCheck && $statusCheck['Status'] !== 'Received') {
        $conn->query("UPDATE purchase SET Status = 'Received' WHERE PurchaseID = '$purchaseID'");

        $details = $conn->query("SELECT ProductID, Quantity FROM purchasedetails WHERE PurchaseID = '$purchaseID'");
        while ($row = $details->fetch_assoc()) {
            $productID = $conn->real_escape_string($row['ProductID']);
            $qty = intval($row['Quantity']);
            $conn->query("UPDATE inventory SET StockQuantity = StockQuantity + $qty WHERE ProductID = '$productID'");
        }
    }
    header("Location: purchase_list.php");
    exit;
}

// Get filters
$statusFilter = $_GET['status'] ?? '';
$supplierFilter = $_GET['supplier'] ?? '';
$dateFilter = $_GET['date'] ?? '';

$where = [];
if ($statusFilter) $where[] = "p.Status = '" . $conn->real_escape_string($statusFilter) . "'";
if ($supplierFilter) $where[] = "s.SupplierID = '" . $conn->real_escape_string($supplierFilter) . "'";
if ($dateFilter) $where[] = "p.PurchaseDate = '" . $conn->real_escape_string($dateFilter) . "'";
$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$supplierList = $conn->query("SELECT SupplierID, SupplierName FROM supplier");
$purchasesResult = $conn->query("SELECT p.*, s.SupplierName FROM purchase p JOIN supplier s ON p.SupplierID = s.SupplierID $whereClause ORDER BY p.PurchaseDate DESC");

$purchaseData = [];
$purchaseIDs = [];
while ($row = $purchasesResult->fetch_assoc()) {
    $purchaseIDs[] = "'" . $row['PurchaseID'] . "'"; // For IN clause in SQL
    $purchaseData[$row['PurchaseID']] = $row;
}

$purchaseProducts = [];
if (!empty($purchaseIDs)) {
    $ids = implode(',', $purchaseIDs);
    $productsResult = $conn->query("SELECT pd.PurchaseID, i.ProductName, pd.Quantity FROM purchasedetails pd JOIN inventory i ON pd.ProductID = i.ProductID WHERE pd.PurchaseID IN ($ids)");
    while ($row = $productsResult->fetch_assoc()) {
        $purchaseProducts[$row['PurchaseID']][] = $row['ProductName'] . ' (x' . $row['Quantity'] . ')';
    }
}?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Purchase List</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="flex">
  <?php include('admin_nav.php'); ?>
  <div class="flex-1 container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-gray-800">Purchase List</h1>
      <a href="purchase_add.php" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2 rounded shadow inline-block">+ Add New Purchase</a>
    </div>

    <form method="get" class="mb-4 flex flex-wrap gap-4">
      <div>
        <label class="mr-2 text-sm font-medium text-gray-700">Status:</label>
        <select name="status" class="border rounded px-3 py-1">
          <option value="">All</option>
          <option value="Ordered" <?= $statusFilter === 'Ordered' ? 'selected' : '' ?>>Ordered</option>
          <option value="Received" <?= $statusFilter === 'Received' ? 'selected' : '' ?>>Received</option>
          <option value="Cancelled" <?= $statusFilter === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>
      </div>
      <div>
        <label class="mr-2 text-sm font-medium text-gray-700">Supplier:</label>
        <select name="supplier" class="border rounded px-3 py-1">
          <option value="">All</option>
          <?php while($s = $supplierList->fetch_assoc()): ?>
            <option value="<?= $s['SupplierID'] ?>" <?= $supplierFilter == $s['SupplierID'] ? 'selected' : '' ?>><?= htmlspecialchars($s['SupplierName']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div>
        <label class="mr-2 text-sm font-medium text-gray-700">Date:</label>
        <input type="date" name="date" value="<?= htmlspecialchars($dateFilter) ?>" class="border rounded px-3 py-1">
      </div>
      <div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-1 rounded">Filter</button>
      </div>
    </form>

    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
      <table class="min-w-full table-auto text-sm text-left">
        <thead class="bg-sky-100 text-gray-600 uppercase">
          <tr>
            <th class="px-4 py-3">Invoice</th>
            <th class="px-4 py-3">Supplier</th>
            <th class="px-4 py-3">Date</th>
            <th class="px-4 py-3">Products</th>
            <th class="px-4 py-3">Total</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php foreach ($purchaseData as $purchaseID => $row): ?>
            <tr class="hover:bg-gray-50">
              <td class="px-4 py-3 font-medium text-blue-600 hover:underline">
                <a href="purchase_detail.php?id=<?= $purchaseID ?>" target="_blank">#<?= htmlspecialchars($row['InvoiceNumber']) ?></a>
              </td>
              <td class="px-4 py-3"><?= htmlspecialchars($row['SupplierName']) ?></td>
              <td class="px-4 py-3"><?= htmlspecialchars($row['PurchaseDate']) ?></td>
              <td class="px-4 py-3">
                <ul class="list-disc list-inside text-gray-700">
                  <?php foreach ($purchaseProducts[$purchaseID] ?? [] as $product): ?>
                    <li><?= htmlspecialchars($product) ?></li>
                  <?php endforeach; ?>
                </ul>
              </td>
              <td class="px-4 py-3">$<?= number_format($row['TotalAmount'], 2) ?></td>
              <td class="px-4 py-3">
                <span class="inline-block px-2 py-1 text-xs rounded-full 
                  <?= $row['Status'] === 'Received' ? 'bg-green-100 text-green-800' : ($row['Status'] === 'Cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') ?>">
                  <?= $row['Status'] ?>
                </span>
              </td>
              <td class="px-4 py-3 space-y-1">
                <?php if ($row['Status'] === 'Ordered'): ?>
                  <a href="?mark_received=<?= $row['PurchaseID'] ?>" class="block text-blue-600 hover:underline">Mark Received</a>
                <?php else: ?>
                  <span class="block text-gray-400">-</span>
                <?php endif; ?>
                <a href="purchase_detail.php?id=<?= $purchaseID ?>" target="_blank" class="block text-indigo-600 hover:underline">View Details</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
