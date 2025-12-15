<?php
// fetch_order_details.php
require 'dbconnection.php';

if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    echo "<p class='text-red-500'>Invalid order ID.</p>";
    exit();
}

$order_id = intval($_GET['order_id']);

// Get Order Basic Info
$order = $conn->query("SELECT o.*, CONCAT(c.FirstName, ' ', c.LastName) AS CustomerName
                        FROM `order` o
                        JOIN `customer` c ON o.CustomerID = c.CustomerID
                        WHERE o.OrderID = $order_id")->fetch_assoc();

if (!$order) {
    echo "<p class='text-red-500'>Order not found.</p>";
    exit();
}

// Get Order Items
$order_items = $conn->query("SELECT od.*, p.ProductName
                             FROM orderdetails od
                             JOIN inventory p ON od.ProductID = p.ProductID
                             WHERE od.OrderID = $order_id");
?>

<div>
  <p><strong>Order ID:</strong> #<?= $order['OrderID'] ?></p>
  <p><strong>Customer:</strong> <?= htmlspecialchars($order['CustomerName']) ?></p>
  <p><strong>Order Date:</strong> <?= date('Y-m-d H:i', strtotime($order['OrderDate'])) ?></p>
  <p><strong>Payment Status:</strong> <?= $order['PaymentStatus'] ?></p>
  <p><strong>Notes:</strong> <?= nl2br(htmlspecialchars($order['Notes'])) ?></p>

  <h3 class="mt-4 font-semibold">Items</h3>
  <table class="w-full mt-2 text-sm">
    <thead>
      <tr class="bg-gray-100">
        <th class="p-1 text-left">Product</th>
        <th class="p-1 text-right">Unit Price</th>
        <th class="p-1 text-right">Quantity</th>
        <th class="p-1 text-right">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($item = $order_items->fetch_assoc()): ?>
        <tr class="border-t">
          <td class="p-1"><?= htmlspecialchars($item['ProductName']) ?></td>
          <td class="p-1 text-right">$<?= number_format($item['UnitPrice'], 2) ?></td>
          <td class="p-1 text-right"><?= $item['Quantity'] ?></td>
          <td class="p-1 text-right">$<?= number_format($item['Subtotal'], 2) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <p class="mt-3 font-bold text-right">Total: $<?= number_format($order['TotalAmount'], 2) ?></p>
</div>
