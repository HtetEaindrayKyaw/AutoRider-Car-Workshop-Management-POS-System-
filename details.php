<?php
// product_detail.php
require 'dbconnection.php';
session_start();

if (!isset($_GET['id'])) {
    header("Location: view_inventory.php");
    exit();
}

$productID = $conn->real_escape_string($_GET['id']);
$productQuery = $conn->query("SELECT * FROM inventory WHERE ProductID = '$productID'");
$product = $productQuery->fetch_assoc();

if (!$product) {
    echo "Product not found.";
    exit();
}

$catID = $conn->real_escape_string($product['CategoryID']);
$brandID = $conn->real_escape_string($product['BrandID']);

$categoryName = $conn->query("SELECT CategoryName FROM category WHERE CategoryID = '$catID'")
    ->fetch_assoc()['CategoryName'] ?? 'Unknown';

$brandName = $conn->query("SELECT BrandName FROM brand WHERE BrandID = '$brandID'")
    ->fetch_assoc()['BrandName'] ?? '—';

$description = $product['Description'] ?? 'No description available.';
$today = date('Y-m-d');

// Promotion logic (safe binding)
$promo_stmt = $conn->prepare("
    SELECT p.DiscountPercent 
    FROM promotiondetails pd 
    JOIN promotion p ON pd.PromotionID = p.PromotionID 
    WHERE pd.ProductID = ? 
      AND p.StartDate <= ? 
      AND p.EndDate >= ?
    LIMIT 1
");
$promo_stmt->bind_param("sss", $productID, $today, $today);
$promo_stmt->execute();
$promo_result = $promo_stmt->get_result();
$promo = $promo_result->fetch_assoc();
$discount = $promo['DiscountPercent'] ?? 0;

// Function to get related categories dynamically
function getRelatedCategoryIDs(mysqli $conn, string $currentCatID): array {
    // Get current category name
    $catRes = $conn->query("SELECT CategoryName FROM category WHERE CategoryID = '$currentCatID'");
    $currentCatName = $catRes->fetch_assoc()['CategoryName'] ?? '';

    $allCats = $conn->query("SELECT CategoryID, CategoryName FROM category");

    $related = [$currentCatID];
    while ($row = $allCats->fetch_assoc()) {
        if ($row['CategoryID'] === $currentCatID) continue;

        // Use similar_text() to calculate textual similarity
        similar_text($currentCatName, $row['CategoryName'], $percent);
        if ($percent >= 50) {
            $related[] = $row['CategoryID'];
        }
    }
    return $related;
}


// Fetch related products from related categories
$relatedCatIDs = getRelatedCategoryIDs($conn, $catID);
$placeholders = implode(',', array_fill(0, count($relatedCatIDs), '?'));
$types = str_repeat('s', count($relatedCatIDs));
$sql = "
    SELECT * FROM inventory 
    WHERE CategoryID IN ($placeholders)
      AND ProductID != ?
      AND StockQuantity > 0
    ORDER BY RAND()
    LIMIT 4
";
$related_stmt = $conn->prepare($sql);
$params = array_merge($relatedCatIDs, [$productID]);
$related_stmt->bind_param($types . 's', ...$params);
$related_stmt->execute();
$related = $related_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($product['ProductName']) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white-100">
<?php include('nav.php'); ?>
<div class="max-w-5xl mx-auto p-6">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-white rounded-xl shadow p-6">
    <div>
      <?php if ($product['ProductImage']): ?>
        <img src="uploads/products/<?= htmlspecialchars($product['ProductImage']) ?>" class="w-full h-auto object-cover rounded-lg">
      <?php endif; ?>
    </div>
    <div class="space-y-4">
      <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($product['ProductName']) ?></h1>
      <div class="flex items-center gap-3">
        <?php if ($discount > 0): ?>
          <p class="text-green-700 font-bold text-2xl">
            $<?= number_format($product['Price'] * (1 - $discount / 100), 2) ?>
          </p>
          <p class="line-through text-gray-500">$<?= number_format($product['Price'], 2) ?></p>
          <p class="text-red-600 font-semibold">Promo <?= $discount ?>%</p>
        <?php else: ?>
          <p class="text-gray-800 font-bold text-2xl">$<?= number_format($product['Price'], 2) ?></p>
        <?php endif; ?>
      </div>

      <table class="w-full text-sm text-left mt-6 border-t pt-4">
        <tbody>
          <tr><td class="font-semibold text-gray-600 pr-4">Category</td><td><?= htmlspecialchars($categoryName) ?></td></tr>
          <tr><td class="font-semibold text-gray-600 pr-4">Description</td><td><?= htmlspecialchars($description) ?></td></tr>
          <tr>
            <td class="font-semibold text-gray-600 pr-4">Stock</td>
            <td>
              <?php if ((int)$product['StockQuantity'] > 0): ?>
                <?= $product['StockQuantity'] ?>
              <?php else: ?>
                <span class="text-red-600 underline">Out of Stock</span>
              <?php endif; ?>
            </td>
          </tr>
          <tr><td class="font-semibold text-gray-600 pr-4">Brand</td><td><?= htmlspecialchars($brandName) ?></td></tr>
        </tbody>
      </table>

      <form method="POST" action="cart.php" class="flex items-center gap-3">
        <input type="hidden" name="product_id" value="<?= $productID ?>">
        <button type="button" onclick="changeQty(-1)" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">−</button>
        <input type="number" name="quantity" id="quantity" min="1" max="<?= $product['StockQuantity'] ?>" value="1" class="w-16 text-center border border-gray-300 rounded">
        <button type="button" onclick="changeQty(1)" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">+</button>
        <button type="submit" name="add_to_cart" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Add to Cart</button>
      </form>
    </div>
  </div>

  <h2 class="text-xl font-semibold text-gray-800 mt-10 mb-4">You might also like</h2>
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <?php while ($item = $related->fetch_assoc()): ?>
      <div class="bg-white shadow rounded-xl p-4 text-center hover:shadow-md">
        <?php if (!empty($item['ProductImage']) && file_exists("uploads/products/" . $item['ProductImage'])): ?>
          <img src="uploads/products/<?= htmlspecialchars($item['ProductImage']) ?>" class="h-32 mx-auto mb-2 object-contain">
        <?php else: ?>
          <div class="h-32 flex items-center justify-center text-gray-400">No Image</div>
        <?php endif; ?>
        <p class="font-semibold text-sm text-gray-800 truncate"><?= htmlspecialchars($item['ProductName']) ?></p>
        <p class="text-gray-500 text-xs mb-2">$<?= number_format($item['Price'], 2) ?></p>
        <a href="details.php?id=<?= $item['ProductID'] ?>" class="inline-block text-sm bg-gray-100 px-3 py-1 rounded hover:bg-gray-200">View</a>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<script>
function changeQty(delta) {
  const input = document.getElementById('quantity');
  let current = parseInt(input.value) || 1;
  const min = parseInt(input.min);
  const max = parseInt(input.max);
  const next = Math.min(max, Math.max(min, current + delta));
  input.value = next;
}
</script>

<?php include('footer.php'); ?>
</body>
</html>
