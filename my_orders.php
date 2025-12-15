<?php
require 'dbconnection.php';
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: Cus_login.php");
    exit();
}

$customerId = $_SESSION['customer_id'];
$stmt = $conn->prepare("SELECT * FROM sales WHERE CustomerID = ? ORDER BY SaleDate DESC");
$stmt->bind_param("s", $customerId);
$stmt->execute();
$sales = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Orders</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .fade-in {
      animation: fadeIn 0.5s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body class="bg-gray-100 min-h-screen">
  <?php include('nav.php'); ?>
  <div class="max-w-6xl mx-auto fade-in p-6">
    <h1 class="text-4xl font-bold text-center text-gray-800 mb-10">My Orders</h1>

    <?php while ($sale = $sales->fetch_assoc()): ?>
      <?php
        $saleId = $sale['SaleID'];
        $itemStmt = $conn->prepare("SELECT i.ProductID, i.ProductName, i.ProductImage, sd.Quantity, sd.UnitPrice, sd.Subtotal FROM saledetails sd JOIN inventory i ON sd.ProductID = i.ProductID WHERE sd.SaleID = ?");
        $itemStmt->bind_param("s", $saleId);
        $itemStmt->execute();
        $result = $itemStmt->get_result();

        $items = [];
        $subtotal = 0;
        while ($row = $result->fetch_assoc()) {
          $pid = $row['ProductID'];
          if (!isset($items[$pid])) {
            $items[$pid] = [
              'ProductName' => $row['ProductName'],
              'ProductImage' => $row['ProductImage'],
              'Quantity' => 0,
              'UnitPrice' => $row['UnitPrice'],
              'Subtotal' => 0.0
            ];
          }
          $items[$pid]['Quantity'] += $row['Quantity'];
          $items[$pid]['Subtotal'] += $row['Subtotal'];
          $subtotal += $row['Subtotal'];
        }
        $itemStmt->close();
        $tax = 2.5;
        $total = $subtotal + $tax;
      ?>

      <div class="bg-white p-6 rounded shadow mb-10">
        <div class="flex justify-between mb-4">
          <h2 class="text-xl font-semibold text-gray-700">Order #<?= htmlspecialchars($saleId) ?></h2>
          <span class="text-gray-500"><?= date('F j, Y', strtotime($sale['SaleDate'])) ?></span>
        </div>
        <table class="w-full text-left border-t border-gray-200">
          <thead class="bg-gray-100">
            <tr>
              <th class="py-2 px-4">Product</th>
              <th class="py-2 px-4 text-center">Quantity</th>
              <th class="py-2 px-4 text-right">Unit Price</th>
              <th class="py-2 px-4 text-right">Subtotal</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($items as $item): ?>
            <tr class="border-b border-gray-200">
              <td class="py-2 px-4 flex items-center gap-3">
                <?php if (!empty($item['ProductImage']) && file_exists('uploads/products/' . $item['ProductImage'])): ?>
                  <img src="uploads/products/<?= htmlspecialchars($item['ProductImage']) ?>" class="w-10 h-10 object-cover rounded">
                <?php else: ?>
                  <div class="w-10 h-10 bg-gray-200 rounded"></div>
                <?php endif; ?>
                <?= htmlspecialchars($item['ProductName']) ?>
              </td>
              <td class="py-2 px-4 text-center"><?= $item['Quantity'] ?></td>
              <td class="py-2 px-4 text-right">$<?= number_format($item['UnitPrice'], 2) ?></td>
              <td class="py-2 px-4 text-right">$<?= number_format($item['Subtotal'], 2) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <div class="text-right font-medium mt-2">
          Subtotal: $<?= number_format($subtotal, 2) ?>
        </div>
        <div class="text-right font-medium">
          Tax: $<?= number_format($tax, 2) ?>
        </div>
        <div class="text-right font-bold mt-1 text-lg">
          Total: $<?= number_format($total, 2) ?>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
  <?php include('footer.php'); ?>
</body>
</html>
