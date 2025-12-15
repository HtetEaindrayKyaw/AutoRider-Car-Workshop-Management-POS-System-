<?php
require 'dbconnection.php';
session_start();

if (!isset($_GET['sale_id'])) {
    echo "<h2>Invalid access.</h2>";
    exit();
}

$saleId = $_GET['sale_id'];

// Fetch sale info
$saleStmt = $conn->prepare("
    SELECT s.SaleID, s.TotalAmount, s.PaymentMethod, s.SaleDate,
           d.ReceiverName, d.PhoneNumber, d.City, d.Township, d.AddressLine, d.DeliveryCost
    FROM sales s
    LEFT JOIN delivery d ON s.SaleID = d.SaleID
    WHERE s.SaleID = ?
");
$saleStmt->bind_param("s", $saleId);
$saleStmt->execute();
$saleResult = $saleStmt->get_result();
$saleInfo = $saleResult->fetch_assoc();
$saleStmt->close();

if (!$saleInfo) {
    echo "<h2>Sale not found.</h2>";
    exit();
}

// Fetch product details
$productStmt = $conn->prepare("
    SELECT sd.ProductID, i.ProductName, i.ProductImage, sd.Quantity, sd.UnitPrice, sd.Subtotal
    FROM saledetails sd
    JOIN inventory i ON sd.ProductID = i.ProductID
    WHERE sd.SaleID = ?
");
$productStmt->bind_param("s", $saleId);
$productStmt->execute();
$productResult = $productStmt->get_result();

$grandTotal = 0;
$fixedTax = 2.5;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Success</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.3/dist/tailwind.min.css" rel="stylesheet">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.7s ease-out;
        }
    </style>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg p-8 animate-fade-in">
        <h1 class="text-3xl font-bold text-green-600 mb-4">🎉 Order Successfully Placed!</h1>

        <div class="mb-4">
            <p><strong>Sale ID:</strong> <?= htmlspecialchars($saleInfo['SaleID']) ?></p>
            <p><strong>Payment Method:</strong> <?= htmlspecialchars($saleInfo['PaymentMethod']) ?></p>
            <p><strong>Sale Date:</strong> <?= htmlspecialchars($saleInfo['SaleDate']) ?></p>
        </div>

        <h2 class="text-xl font-semibold text-gray-700 mb-2">📦 Delivery Details</h2>
        <ul class="list-disc list-inside bg-gray-50 p-4 rounded mb-6">
            <li><strong>Receiver:</strong> <?= htmlspecialchars($saleInfo['ReceiverName']) ?></li>
            <li><strong>Phone:</strong> <?= htmlspecialchars($saleInfo['PhoneNumber']) ?></li>
            <li><strong>City:</strong> <?= htmlspecialchars($saleInfo['City']) ?></li>
            <li><strong>Township:</strong> <?= htmlspecialchars($saleInfo['Township']) ?></li>
            <li><strong>Address:</strong> <?= htmlspecialchars($saleInfo['AddressLine']) ?></li>
            <li><strong>Delivery Fee:</strong> <?= number_format($saleInfo['DeliveryCost'], 2) ?> Ks</li>
        </ul>

        <h2 class="text-xl font-semibold text-gray-700 mb-2">🛒 Purchased Items</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                <thead class="bg-gray-200 text-sm text-gray-700">
                    <tr>
                        <th class="px-4 py-2 border">Image</th>
                        <th class="px-4 py-2 border">Product</th>
                        <th class="px-4 py-2 border">Qty</th>
                        <th class="px-4 py-2 border">Unit Price</th>
                        <th class="px-4 py-2 border">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                <?php
                $grandTotal = 0;
                while ($item = $productResult->fetch_assoc()):
                    $grandTotal += $item['Subtotal'];
                    $imagePath = 'uploads/products/' . htmlspecialchars($item['ProductImage']);
                ?>
                    <tr class="text-center border-t">
                        <td class="px-2 py-2">
                            <img src="<?= $imagePath ?>" alt="Product Image" class="w-16 h-16 object-contain mx-auto">
                        </td>
                        <td class="px-4 py-2"><?= htmlspecialchars($item['ProductName']) ?></td>
                        <td class="px-4 py-2"><?= $item['Quantity'] ?></td>
                        <td class="px-4 py-2 text-right"><?= number_format($item['UnitPrice'], 2) ?> Ks</td>
                        <td class="px-4 py-2 text-right"><?= number_format($item['Subtotal'], 2) ?> Ks</td>
                    </tr>
                <?php endwhile; ?>
                    <tr class="font-semibold bg-gray-50 border-t">
                        <td colspan="4" class="text-right px-4 py-2">Subtotal:</td>
                        <td class="text-right px-4 py-2"><?= number_format($grandTotal, 2) ?> Ks</td>
                    </tr>
                    <tr class="font-semibold border-t">
                        <td colspan="4" class="text-right px-4 py-2">Delivery Fee:</td>
                        <td class="text-right px-4 py-2"><?= number_format($saleInfo['DeliveryCost'], 2) ?> Ks</td>
                    </tr>
                    <tr class="font-semibold border-t">
                        <td colspan="4" class="text-right px-4 py-2">Fixed Tax:</td>
                        <td class="text-right px-4 py-2"><?= number_format($fixedTax, 2) ?> Ks</td>
                    </tr>
                    <tr class="bg-green-100 font-bold border-t">
                        <td colspan="4" class="text-right px-4 py-2">Total Amount:</td>
                        <td class="text-right px-4 py-2">
                            <?= number_format($saleInfo['TotalAmount'] + $fixedTax, 2) ?> Ks
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <div class="text-center mt-6">
            <a href="view_inventory.php" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition duration-300">Continue Shopping</a>
        </div>
    </div>
</body>
</html>
