<?php
// customer_promotions.php
require 'dbconnection.php';

$today = date('Y-m-d');

$query = "
    SELECT p.PromotionID, p.PromotionName, p.Description, p.StartDate, p.EndDate, p.DiscountPercent,
           i.ProductName, i.Price
    FROM promotion p
    JOIN promotiondetails pd ON p.PromotionID = pd.PromotionID
    JOIN inventory i ON pd.ProductID = i.ProductID
    WHERE p.StartDate <= ? AND p.EndDate >= ?
    ORDER BY p.StartDate DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $today, $today);
$stmt->execute();
$result = $stmt->get_result();

$promotions = [];
while ($row = $result->fetch_assoc()) {
    $pid = $row['PromotionID'];
    $promotions[$pid]['info'] = [
        'name' => $row['PromotionName'],
        'desc' => $row['Description'],
        'start' => $row['StartDate'],
        'end' => $row['EndDate'],
        'discount' => $row['DiscountPercent']
    ];
    $promotions[$pid]['products'][] = [
        'name' => $row['ProductName'],
        'original' => $row['Price'],
        'discounted' => round($row['Price'] * (1 - $row['DiscountPercent'] / 100), 2)
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Active Promotions</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-5xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Active Promotions</h1>

        <?php foreach ($promotions as $promo): ?>
            <div class="mb-8 bg-white shadow rounded p-4">
                <h2 class="text-xl font-semibold text-sky-700"><?php echo htmlspecialchars($promo['info']['name']); ?></h2>
                <p class="text-gray-600 mb-2"><?php echo htmlspecialchars($promo['info']['desc']); ?></p>
                <p class="text-sm text-gray-500 mb-4">From <?php echo $promo['info']['start']; ?> to <?php echo $promo['info']['end']; ?> - <strong><?php echo $promo['info']['discount']; ?>% Off</strong></p>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    <?php foreach ($promo['products'] as $product): ?>
                        <div class="border p-3 rounded bg-gray-50">
                            <h3 class="font-semibold"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="text-sm line-through text-red-500">$<?php echo number_format($product['original'], 2); ?></p>
                            <p class="text-lg font-bold text-green-600">$<?php echo number_format($product['discounted'], 2); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($promotions)): ?>
            <p class="text-gray-600">No promotions are currently active.</p>
        <?php endif; ?>
    </div>
</body>
</html>
