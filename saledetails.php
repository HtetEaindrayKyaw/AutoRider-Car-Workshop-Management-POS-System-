<?php
require 'dbconnection.php';

$saleID = $_GET['sale_id'] ?? null;

if (!$saleID) {
    echo "<p class='text-red-500'>Sale ID is missing.</p>";
    exit;
}

// Update status on POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPaymentStatus = $_POST['payment_status'] ?? null;
    $newDeliveryStatus = $_POST['delivery_status'] ?? null;

    if ($newPaymentStatus) {
        $stmt = $conn->prepare("UPDATE payment SET PaymentStatus = ? WHERE SaleID = ?");
        $stmt->bind_param("ss", $newPaymentStatus, $saleID);
        $stmt->execute();
    }

    if ($newDeliveryStatus) {
        $stmt = $conn->prepare("UPDATE sales SET DeliveryStatus = ? WHERE SaleID = ?");
        $stmt->bind_param("ss", $newDeliveryStatus, $saleID);
        $stmt->execute();
    }
}

// Fetch sale info
$query = "SELECT s.SaleID, s.SaleDate, s.TotalAmount, s.DeliveryStatus, s.PaymentMethod,
            c.FirstName, c.LastName, c.Email, c.PhoneNumber,
            d.ReceiverName, d.City, d.Township, d.AddressLine, d.DeliveryCost,
            p.PaymentStatus, p.PaymentAmount, p.PaymentDate
        FROM sales s
        LEFT JOIN customer c ON s.CustomerID = c.CustomerID
        LEFT JOIN delivery d ON s.SaleID = d.SaleID
        LEFT JOIN payment p ON s.SaleID = p.SaleID
        WHERE s.SaleID = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $saleID);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

// Fetch sale details
$itemsQuery = "SELECT sd.Quantity, sd.UnitPrice, sd.Subtotal, p.ProductName FROM saledetails sd
                JOIN inventory p ON sd.ProductID = p.ProductID WHERE sd.SaleID = ?";
$stmt = $conn->prepare($itemsQuery);
$stmt->bind_param("s", $saleID);
$stmt->execute();
$items = $stmt->get_result();
?>

<body class="bg-gray-100">
<div class="flex">
    <?php include('admin_nav.php'); ?>
    <main class="flex-1 p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Sale Details - #<?= htmlspecialchars($saleID) ?></h1>

        <div class="grid grid-cols-2 gap-6 mb-6">
            <div class="bg-white p-4 rounded shadow">
                <h2 class="text-lg font-semibold mb-2">Customer Info</h2>
                <p><strong>Name:</strong> <?= htmlspecialchars($order['FirstName'] . ' ' . $order['LastName']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($order['Email']) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($order['PhoneNumber']) ?></p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h2 class="text-lg font-semibold mb-2">Delivery Info</h2>
                <p><strong>Receiver:</strong> <?= htmlspecialchars($order['ReceiverName']) ?></p>
                <p><strong>Address:</strong> <?= htmlspecialchars($order['AddressLine']) ?></p>
                <p><strong>City/Town:</strong> <?= htmlspecialchars($order['City'] . ', ' . $order['Township']) ?></p>
                <p><strong>Delivery Cost:</strong> $<?= number_format($order['DeliveryCost'], 2) ?></p>
            </div>
        </div>

        <div class="bg-white p-4 rounded shadow mb-6">
            <h2 class="text-lg font-semibold mb-2">Order Items</h2>
            <table class="min-w-full text-sm">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-4 py-2 text-left">Product</th>
                        <th class="px-4 py-2 text-center">Quantity</th>
                        <th class="px-4 py-2 text-right">Unit Price</th>
                        <th class="px-4 py-2 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = $items->fetch_assoc()): ?>
                    <tr class="border-t">
                        <td class="px-4 py-2"> <?= htmlspecialchars($item['ProductName']) ?> </td>
                        <td class="px-4 py-2 text-center"> <?= $item['Quantity'] ?> </td>
                        <td class="px-4 py-2 text-right">$<?= number_format($item['UnitPrice'], 2) ?></td>
                        <td class="px-4 py-2 text-right">$<?= number_format($item['Subtotal'], 2) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="bg-white p-4 rounded shadow mb-6">
            <h2 class="text-lg font-semibold mb-2">Summary & Status</h2>
            <p><strong>Sale Date:</strong> <?= date('Y-m-d', strtotime($order['SaleDate'])) ?></p>
            <p><strong>Total:</strong> $<?= number_format($order['TotalAmount'], 2) ?></p>
            <p><strong>Payment Method:</strong> <?= htmlspecialchars($order['PaymentMethod']) ?></p>
            <p><strong>Payment Date:</strong> <?= date('Y-m-d', strtotime($order['PaymentDate'])) ?></p>

            <form method="POST" class="mt-4 grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium">Payment Status</label>
                    <select name="payment_status" class="w-full border p-2 rounded">
                        <?php foreach (["Pending", "Completed", "Failed"] as $status): ?>
                            <option value="<?= $status ?>" <?= $order['PaymentStatus'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block font-medium">Delivery Status</label>
                    <select name="delivery_status" class="w-full border p-2 rounded">
                        <?php foreach (["Pending", "Shipped", "Delivered"] as $status): ?>
                            <option value="<?= $status ?>" <?= $order['DeliveryStatus'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-span-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update Status</button>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
