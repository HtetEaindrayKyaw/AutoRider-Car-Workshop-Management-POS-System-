<?php
// fetch_sale_details.php
require 'dbconnection.php';

if (!isset($_GET['sale_id'])) {
    exit("Sale ID missing.");
}

$saleId = intval($_GET['sale_id']);

$stmt = $conn->prepare("SELECT i.ProductName, sd.Quantity, sd.UnitPrice, sd.Subtotal FROM saledetails sd JOIN inventory i ON sd.ProductID = i.ProductID WHERE sd.SaleID = ?");
$stmt->bind_param("i", $saleId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>No items found for this sale.</p>";
    exit();
}

echo "<table class='w-full table-auto'>
        <thead>
            <tr class='bg-gray-100'>
                <th class='p-2 border'>Product</th>
                <th class='p-2 border'>Qty</th>
                <th class='p-2 border'>Unit Price</th>
                <th class='p-2 border'>Subtotal</th>
            </tr>
        </thead>
        <tbody>";

while ($item = $result->fetch_assoc()) {
    echo "<tr>
            <td class='p-2 border'>" . htmlspecialchars($item['ProductName']) . "</td>
            <td class='p-2 border text-center'>" . $item['Quantity'] . "</td>
            <td class='p-2 border text-right'>$" . number_format($item['UnitPrice'], 2) . "</td>
            <td class='p-2 border text-right'>$" . number_format($item['Subtotal'], 2) . "</td>
          </tr>";
}

echo "</tbody></table>";
$stmt->close();
