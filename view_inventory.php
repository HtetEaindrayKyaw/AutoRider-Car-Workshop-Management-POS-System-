<?php
// /pages/view_inventory.php
require 'dbconnection.php';
session_start();

// --- SETTINGS ---
$RECENT_LIMIT = 8;
$RECENT_DAYS = null; // recent limit by date

// --- PROMO MAP ---
$today = date('Y-m-d');
$promo_sql = "SELECT pd.ProductID, p.DiscountPercent
              FROM promotiondetails pd
              JOIN promotion p ON pd.PromotionID = p.PromotionID
              WHERE p.StartDate <= ? AND p.EndDate >= ?";
$promo_stmt = $conn->prepare($promo_sql);
$promo_stmt->bind_param('ss', $today, $today);
$promo_stmt->execute();
$promo_res = $promo_stmt->get_result();
$promo_map = [];
while ($r = $promo_res->fetch_assoc()) {
    $promo_map[$r['ProductID']] = (float)$r['DiscountPercent'];
}

// --- PAGINATION LOGIC ---
$limit = 16;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$count_sql = "SELECT COUNT(*) AS total FROM inventory WHERE StockQuantity > 0";
$total_products = $conn->query($count_sql)->fetch_assoc()['total'];
$total_pages = ceil($total_products / $limit);

$catalog_sql = "SELECT ProductID, ProductName, ProductImage, Price, StockQuantity
                FROM inventory WHERE StockQuantity > 0
                LIMIT $limit OFFSET $offset";
$catalog = $conn->query($catalog_sql);

// --- RECENT / POPULAR ---
$recent_products = [];
$recent_heading = 'Recently Purchased by You';

if (isset($_SESSION['CustomerID']) && $_SESSION['CustomerID'] !== '') {
    $customerID = $_SESSION['CustomerID'];
    $recent_sql = "SELECT i.ProductID, i.ProductName, i.ProductImage, i.Price,
                          MAX(s.SaleDate) AS LastPurchased
                   FROM Sales s
                   JOIN SaleDetails sd ON s.SaleID = sd.SaleID
                   JOIN Inventory i ON sd.ProductID = i.ProductID
                   WHERE s.CustomerID = ? AND s.DeliveryStatus = 'Delivered'" .
                   ($RECENT_DAYS ? " AND s.SaleDate >= DATE_SUB(CURDATE(), INTERVAL {$RECENT_DAYS} DAY)" : '') .
                   " GROUP BY i.ProductID ORDER BY LastPurchased DESC LIMIT ?";
    $recent_stmt = $conn->prepare($recent_sql);
    $recent_stmt->bind_param('si', $customerID, $RECENT_LIMIT);
    $recent_stmt->execute();
    $recent_res = $recent_stmt->get_result();
    while ($row = $recent_res->fetch_assoc()) $recent_products[] = $row;
}

if (empty($recent_products)) {
    $recent_heading = 'Popular Right Now';
    $popular_sql = "SELECT i.ProductID, i.ProductName, i.ProductImage, i.Price,
                           COUNT(*) AS PurchasedCount
                    FROM SaleDetails sd
                    JOIN Inventory i ON sd.ProductID = i.ProductID
                    GROUP BY i.ProductID
                    ORDER BY PurchasedCount DESC
                    LIMIT ?";
    $popular_stmt = $conn->prepare($popular_sql);
    $popular_stmt->bind_param('i', $RECENT_LIMIT);
    $popular_stmt->execute();
    $popular_res = $popular_stmt->get_result();
    while ($row = $popular_res->fetch_assoc()) $recent_products[] = $row;
}

// --- HELPERS ---
function safe($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function img_src($f) {
    if (trim($f) === '') return 'Image/placeholder.jpg';
    if (strpos($f, 'http') === 0 || strpos($f, 'uploads/') === 0) return $f;
    return 'uploads/products/' . $f;
}
function price_html($p, $map) {
    $pid = $p['ProductID'];
    $price = (float)$p['Price'];
    if (!isset($map[$pid]) || $map[$pid] <= 0) return '<p class="text-gray-900 font-semibold">$' . number_format($price, 2) . '</p>';
    $discount = $map[$pid];
    $final = $price * (1 - ($discount / 100));
    return '<div class="flex items-baseline gap-2">'
        . '<p class="text-emerald-700 font-bold text-lg">$' . number_format($final, 2) . '</p>'
        . '<p class="text-gray-400 line-through text-sm">$' . number_format($price, 2) . '</p>'
        . '</div>';
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Products • Auto Rider</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-800">
  <?php include 'nav.php'; ?>

  <!-- Hero -->
  <header class="bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
      <div>
        <h1 class="text-4xl font-bold tracking-tight">Shopping Cart</h1>
        <p class="mt-3 text-gray-600 max-w-prose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed eget libero feugiat, faucibus libero id, scelerisque quam.</p>
        <div class="mt-6">
          <a href="#catalog" class="inline-flex items-center rounded-md bg-yellow-500 px-5 py-3 text-white font-semibold shadow hover:bg-yellow-600">Browse Products</a>
        </div>
      </div>
      <div class="justify-self-center md:justify-self-end">
        <img src="Image/Shop.jpg" alt="Shopping cart illustration" class="w-full max-w-md">
      </div>
    </div>
  </header>

  <!-- Recent / Popular -->
 <!--  <?php if (!empty($recent_products)): ?>
  <section class="bg-gray-50 border-y border-gray-100">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
      <div class="flex items-end justify-between mb-6">
        <div>
          <h2 class="text-2xl md:text-3xl font-bold tracking-tight"><?php echo safe($recent_heading); ?></h2>
          <?php if ($recent_heading === 'Recently Purchased by You'): ?>
            <p class="text-sm text-gray-500 mt-1">Based on your past orders<?php echo $RECENT_DAYS ? ' in the last ' . (int)$RECENT_DAYS . ' days' : ''; ?>.</p>
          <?php else: ?>
            <p class="text-sm text-gray-500 mt-1">Top picks other shoppers are buying.</p>
          <?php endif; ?>
        </div>
        <a href="#catalog" class="text-sm font-medium text-blue-600 hover:text-blue-700">View all</a>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php foreach ($recent_products as $p): ?>
          <div class="group relative rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden hover:shadow-md">
            <div class="relative">
              <?php if (isset($promo_map[$p['ProductID']])): ?>
                <span class="absolute left-3 top-3 z-10 rounded-full bg-red-600/90 px-2.5 py-1 text-xs font-semibold text-white">-<?php echo (int)$promo_map[$p['ProductID']]; ?>%</span>
              <?php endif; ?>
              <img src="<?php echo safe(img_src($p['ProductImage'])); ?>" alt="<?php echo safe($p['ProductName']); ?>" class="w-full h-48 object-cover">
            </div>
            <div class="p-4">
              <h3 class="font-semibold truncate" title="<?php echo safe($p['ProductName']); ?>"><?php echo safe($p['ProductName']); ?></h3>
              <div class="mt-1"><?php echo price_html($p, $promo_map); ?></div>
              <?php if (!empty($p['LastPurchased'])): ?>
                <p class="mt-1 text-xs text-gray-500">Last purchased <?php echo date('M j, Y', strtotime($p['LastPurchased'])); ?></p>
              <?php endif; ?>

              <div class="mt-4 flex items-center gap-2">
                <form method="POST" action="cart.php" class="flex items-center gap-2">
                  <input type="hidden" name="product_id" value="<?php echo safe($p['ProductID']); ?>">
                  <input type="hidden" name="quantity" value="1">
                  <button type="submit" name="add_to_cart" class="inline-flex justify-center items-center rounded-md bg-blue-600 px-3 py-2 text-white text-sm font-medium hover:bg-blue-700">Add to Cart</button>
                </form>
                <a class="inline-flex justify-center items-center rounded-md bg-gray-100 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200" href="details.php?id=<?php echo safe($p['ProductID']); ?>">View</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?> -->

  <!-- Catalog -->
  <section id="catalog" class="bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
      <h2 class="text-2xl md:text-3xl font-bold tracking-tight mb-6">Available Products</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php while ($p = $catalog->fetch_assoc()): ?>
          <div class="group relative rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden hover:shadow-md">
            <div class="relative">
              <?php if (isset($promo_map[$p['ProductID']])): ?>
                <span class="absolute left-3 top-3 z-10 rounded-full bg-red-600/90 px-2.5 py-1 text-xs font-semibold text-white">-<?php echo (int)$promo_map[$p['ProductID']]; ?>%</span>
              <?php endif; ?>
              <img src="<?php echo safe(img_src($p['ProductImage'])); ?>" alt="<?php echo safe($p['ProductName']); ?>" class="w-full h-48 object-cover">
            </div>
            <div class="p-4">
              <h3 class="font-semibold truncate" title="<?php echo safe($p['ProductName']); ?>"><?php echo safe($p['ProductName']); ?></h3>
              <div class="mt-1"><?php echo price_html($p, $promo_map); ?></div>
              <p class="mt-1 text-xs text-gray-500">Stock: <?php echo (int)$p['StockQuantity']; ?></p>
              <div class="mt-4 flex items-center gap-2">
                <form method="POST" action="cart.php" class="flex items-center gap-2">
                  <input type="hidden" name="product_id" value="<?php echo safe($p['ProductID']); ?>">
                  <input type="number" name="quantity" value="1" min="1" max="<?php echo (int)$p['StockQuantity']; ?>" class="w-20 rounded border border-gray-300 px-2 py-1 text-sm">
                  <button type="submit" name="add_to_cart" class="inline-flex justify-center items-center rounded-md bg-blue-600 px-3 py-2 text-white text-sm font-medium hover:bg-blue-700">Add to Cart</button>
                </form>
                <a class="inline-flex justify-center items-center rounded-md bg-gray-100 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200" href="details.php?id=<?php echo safe($p['ProductID']); ?>">View</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>

      <div class="flex justify-center mt-10 space-x-2 text-sm font-medium">
  <?php if ($page > 1): ?>
    <a href="?page=<?= $page - 1 ?>" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">← Prev</a>
  <?php endif; ?>

  <?php for ($i = 1; $i <= $total_pages; $i++): ?>
    <a href="?page=<?= $i ?>"
       class="px-4 py-2 rounded <?= $i === $page ? 'bg-blue-600 text-white' : 'bg-gray-100 hover:bg-gray-200' ?>">
      <?= $i ?>
    </a>
  <?php endfor; ?>

  <?php if ($page < $total_pages): ?>
    <a href="?page=<?= $page + 1 ?>" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Next →</a>
  <?php endif; ?>
</div>

    </div>


  </section>

  <?php include 'footer.php'; ?>
</body>
</html>
