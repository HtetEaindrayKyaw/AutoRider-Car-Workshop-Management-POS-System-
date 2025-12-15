<?php
require 'dbconnection.php';

// Fetch sales data with JOINs
$sql = "SELECT 
    s.SaleID,
    s.SaleDate,
    s.TotalAmount,
    s.DeliveryStatus,
    s.PaymentMethod,
    c.FirstName,
    c.LastName,
    c.Email,
    p.PaymentStatus,
    p.PaymentAmount,
    d.City,
    d.Township,
    COUNT(sd.SaleDetailID) AS ProductCount
FROM sales s
LEFT JOIN customer c ON s.CustomerID = c.CustomerID
LEFT JOIN payment p ON s.SaleID = p.SaleID
LEFT JOIN delivery d ON s.SaleID = d.SaleID
LEFT JOIN saledetails sd ON s.SaleID = sd.SaleID
GROUP BY s.SaleID
ORDER BY s.SaleDate DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>
<body class="bg-gray-100">
<div class="flex">
    <?php include('admin_nav.php'); ?>
    <main class="flex-1 p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Manage Sales</h1>

        <table class="min-w-full table-auto bg-white shadow rounded overflow-hidden">
            <thead class="bg-blue-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2">Sale ID</th>
                    <th class="px-4 py-2">Customer</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Date</th>
                    <th class="px-4 py-2">Amount</th>
                    <th class="px-4 py-2">Products</th>
                    <th class="px-4 py-2">Payment</th>
                    <th class="px-4 py-2">Delivery</th>
                    <th class="px-4 py-2">City</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr class="border-t hover:bg-gray-50 text-sm">
                    <td class="px-4 py-2 font-medium text-gray-800">#<?= $row['SaleID'] ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']) ?></td>
                    <td class="px-4 py-2 text-gray-500"><?= htmlspecialchars($row['Email']) ?></td>
                    <td class="px-4 py-2 text-gray-600"><?= date('Y-m-d', strtotime($row['SaleDate'])) ?></td>
                    <td class="px-4 py-2">$<?= number_format($row['TotalAmount'], 2) ?></td>
                    <td class="px-4 py-2 text-center"><?= $row['ProductCount'] ?></td>
                    <td class="px-4 py-2">
                        <span class="text-xs px-2 py-1 rounded-full <?=
                            $row['PaymentStatus'] === 'Completed' ? 'bg-green-100 text-green-700' : (
                            $row['PaymentStatus'] === 'Pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')
                        ?>">
                            <?= htmlspecialchars($row['PaymentStatus']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-2">
                        <span class="text-xs px-2 py-1 rounded-full <?=
                            $row['DeliveryStatus'] === 'Delivered' ? 'bg-green-100 text-green-700' : (
                            $row['DeliveryStatus'] === 'Shipped' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700')
                        ?>">
                            <?= htmlspecialchars($row['DeliveryStatus']) ?>
                        </span>
                    </td>
                    <td class="px-4 py-2 text-gray-500"><?= htmlspecialchars($row['City'] . ', ' . $row['Township']) ?></td>
                    <td class="px-4 py-2">
                        <a href="saledetails.php?sale_id=<?= $row['SaleID'] ?>" class="text-blue-600 hover:underline">View</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</div>
</body>

</html>