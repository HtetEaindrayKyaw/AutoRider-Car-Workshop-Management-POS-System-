<?php
// File: search_results.php
require 'dbconnection.php';

$query = trim($_GET['q'] ?? '');
$results = [];

if ($query !== '') {
    $like = "%$query%";

    // Search products
    $stmt = $conn->prepare("SELECT 'product' AS type, ProductID AS id, ProductName AS name, description FROM inventory WHERE ProductName LIKE ?");
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $productResults = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Search services
    $stmt = $conn->prepare("SELECT 'service' AS type, ServiceID AS id, ServiceName AS name, Description AS description FROM service WHERE ServiceName LIKE ?");
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $serviceResults = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $results = array_merge($productResults, $serviceResults);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-5xl mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Search Results for: "<?= htmlspecialchars($query) ?>"</h1>

        <?php if (empty($results)): ?>
            <p class="text-gray-600">No matching products or services found.</p>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php foreach ($results as $item): ?>
                    <div class="bg-white shadow rounded p-4">
                        <p class="text-sm text-gray-500 uppercase"><?= ucfirst($item['type']) ?></p>
                        <h2 class="text-lg font-bold"><?= htmlspecialchars($item['name']) ?></h2>
                        <p class="text-gray-700 mt-1"><?= htmlspecialchars($item['description']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <a href="Home.php" class="inline-block mt-6 text-blue-600 hover:underline">&larr; Back to Home</a>
    </div>
</body>
</html>
