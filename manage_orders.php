
<?php
// admin_sales.php
session_start();
require 'dbconnection.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Update delivery status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $autoID = $_POST['auto_id'];
    $newStatus = $_POST['delivery_status'];

    $stmt = $conn->prepare("UPDATE sales SET DeliveryStatus = ? WHERE AutoID = ?");
    $stmt->bind_param("si", $newStatus, $autoID);
    $stmt->execute();
    $stmt->close();
}

// Filters
$filterMethod = $_GET['payment_method'] ?? '';
$filterDate = $_GET['sale_date'] ?? '';
$whereClauses = [];

if ($filterMethod !== '') {
    $whereClauses[] = "PaymentMethod = '" . mysqli_real_escape_string($conn, $filterMethod) . "'";
}
if ($filterDate !== '') {
    $whereClauses[] = "DATE(SaleDate) = '" . mysqli_real_escape_string($conn, $filterDate) . "'";
}
$whereSQL = count($whereClauses) ? ('WHERE ' . implode(' AND ', $whereClauses)) : '';

// Fetch all filtered data
$sql = "SELECT * FROM sales $whereSQL ORDER BY SaleDate DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
<div class="flex">
    <?php include('admin_nav.php'); ?>
    <div class="flex-1 container mx-auto px-4 py-6">
        <h2 class="text-2xl font-bold mb-4">All Sales Data</h2>

        <form method="GET" class="mb-4 flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700">Payment Method</label>
                <select name="payment_method" class="mt-1 block w-full border border-gray-300 rounded px-3 py-2">
                    <option value="">All</option>
                    <option value="Paypal" <?= $filterMethod === 'Paypal' ? 'selected' : '' ?>>Paypal</option>
                    <option value="Visa" <?= $filterMethod === 'Visa' ? 'selected' : '' ?>>Visa</option>
                    <option value="Master Card" <?= $filterMethod === 'Master Card' ? 'selected' : '' ?>>Master Card</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Sale Date</label>
                <input type="date" name="sale_date" value="<?= htmlspecialchars($filterDate) ?>" class="mt-1 block w-full border border-gray-300 rounded px-3 py-2">
            </div>
            <div>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 mt-6">Filter</button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
                <thead>
                    <tr class="bg-blue-100 text-left text-sm uppercase font-semibold text-gray-800">
                        <th class="px-6 py-4">AutoID</th>
                        <th class="px-6 py-4">SaleID</th>
                        <th class="px-6 py-4">CustomerID</th>
                        <th class="px-6 py-4">TotalAmount</th>
                        <th class="px-6 py-4">PaymentMethod</th>
                        <th class="px-6 py-4">SaleDate</th>
                        <th class="px-6 py-4">DeliveryStatus</th>
                        <th class="px-6 py-4">Action</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="border-t">
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($row['AutoID']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($row['SaleID']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($row['CustomerID']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($row['TotalAmount']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($row['PaymentMethod']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($row['SaleDate']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <form method="POST" class="flex items-center space-x-2">
                                    <input type="hidden" name="auto_id" value="<?= $row['AutoID'] ?>">
                                    <select name="delivery_status" class="border border-gray-300 rounded px-2 py-1 text-sm">
                                        <option value="Pending" <?= $row['DeliveryStatus'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="Shipped" <?= $row['DeliveryStatus'] == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                                        <option value="Delivered" <?= $row['DeliveryStatus'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                    </select>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                    <button type="submit" name="update_status" class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
