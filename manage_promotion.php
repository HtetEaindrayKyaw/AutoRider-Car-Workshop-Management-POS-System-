<?php
// admin_promotion.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

require 'dbconnection.php';

// Add new promotion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['promotion_name']);
    $desc = trim($_POST['description']);
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $discount = (float)$_POST['discount_percent'];
    $productIDs = $_POST['product_ids'] ?? [];

    $stmt = $conn->prepare("INSERT INTO promotion (PromotionName, Description, StartDate, EndDate, DiscountPercent) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssd", $name, $desc, $start, $end, $discount);
    $stmt->execute();
    $promoID = $stmt->insert_id;
    $stmt->close();

    if ($promoID && count($productIDs) > 0) {
        $detailStmt = $conn->prepare("INSERT INTO promotiondetails (PromotionID, ProductID) VALUES (?, ?)");
        $checkStmt = $conn->prepare("SELECT 1 FROM inventory WHERE ProductID = ?");

        foreach ($productIDs as $pid) {
            $pid = trim($pid);
            $checkStmt->bind_param("s", $pid);
            $checkStmt->execute();
            $checkStmt->store_result();

            if ($checkStmt->num_rows > 0) {
                $detailStmt->bind_param("is", $promoID, $pid);
                $detailStmt->execute();
            }
        }

        $checkStmt->close();
        $detailStmt->close();
    }

    header("Location: manage_promotion.php?success=1");
    exit;
}

// Fetch all promotions with their products
$promotions = $conn->query("SELECT * FROM promotion ORDER BY StartDate DESC");
$products = $conn->query("SELECT ProductID, ProductName FROM inventory");

// Fetch product names per promotion
$promo_products = [];
$promo_map = $conn->query("SELECT pd.PromotionID, i.ProductName FROM promotiondetails pd JOIN inventory i ON pd.ProductID = i.ProductID");
while ($row = $promo_map->fetch_assoc()) {
    $promo_products[$row['PromotionID']][] = $row['ProductName'];
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Promotions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <div class="flex">
    <?php include('admin_nav.php'); ?>

    <!-- Main Content -->
    <div class="flex-1 p-6 md:ml-6 space-y-10">
        <div class="max-w-5xl mx-auto">
        <h2 class="text-xl font-semibold mb-4">Existing Promotions</h2>
        <table class="w-full bg-white rounded shadow text-left text-sm">
          <thead class="bg-sky-200 text-xs font-semibold uppercase text-gray-700">
            <tr>
              <th class="p-2">Name</th>
              <th class="p-2">Discount</th>
              <th class="p-2">Start</th>
              <th class="p-2">End</th>
              <th class="p-2">Products</th>
              <th class="p-2">Description</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $promotions->fetch_assoc()): ?>
              <tr class="border-t">
                <td class="p-2 font-semibold"><?= $row['PromotionName'] ?></td>
                <td class="p-2 text-blue-700 font-medium"><?= $row['DiscountPercent'] ?>%</td>
                <td class="p-2"><?= $row['StartDate'] ?></td>
                <td class="p-2"><?= $row['EndDate'] ?></td>
                <td class="p-2 text-sm">
                  <?php
                  $productsList = $promo_products[$row['PromotionID']] ?? [];
                  foreach ($productsList as $productName) {
                    echo '<span class="inline-block bg-green-100 text-green-800 text-xs font-medium mr-1 mb-1 px-2 py-1 rounded">' . htmlspecialchars($productName) . '</span>';
                  }
                  ?>
                </td>
                <td class="p-2 text-sm"><?= $row['Description'] ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <div class="max-w-4xl mx-auto bg-white rounded shadow p-6">
        <h1 class="text-2xl font-bold mb-4">Add Promotion</h1>
        <form method="post" class="space-y-4">
          <div>
            <label class="block font-medium">Promotion Name</label>
            <input type="text" required name="promotion_name" class="w-full border p-2 rounded">
          </div>
          <div>
            <label class="block font-medium">Description</label>
            <textarea name="description" required class="w-full border p-2 rounded"></textarea>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block font-medium">Start Date</label>
              <input type="date" name="start_date" required class="w-full border p-2 rounded">
            </div>
            <div>
              <label class="block font-medium">End Date</label>
              <input type="date" name="end_date" required class="w-full border p-2 rounded">
            </div>
          </div>
          <div>
            <label class="block font-medium">Discount (%)</label>
            <input type="number" step="0.01" name="discount_percent" required class="w-full border p-2 rounded">
          </div>
          <div x-data="productGridSelector()" class="space-y-2">
  <label class="block font-medium mb-1">Select Products <span class="text-red-500">*</span></label>

  <!-- Grid Buttons -->
  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
    <template x-for="product in products" :key="product.id">
      <button
        type="button"
        @click="toggle(product.id)"
        :class="selectedIds.includes(product.id) 
          ? 'bg-blue-600 text-white' 
          : 'bg-gray-100 text-black'"
        class="rounded-md px-4 py-3 text-center border hover:border-blue-600 transition"
        x-text="product.name"
      ></button>
    </template>
  </div>

  <!-- Hidden form inputs -->
  <template x-for="id in selectedIds" :key="id">
    <input type="hidden" name="product_ids[]" :value="id">
  </template>
</div>

<script>
function productGridSelector() {
  return {
    selectedIds: [],
    toggle(id) {
      this.selectedIds.includes(id)
        ? this.selectedIds = this.selectedIds.filter(i => i !== id)
        : this.selectedIds.push(id);
    },
    products: [
      <?php $products->data_seek(0); while ($p = $products->fetch_assoc()): ?>
        { id: '<?= $p['ProductID'] ?>', name: '<?= addslashes($p['ProductName']) ?>' },
      <?php endwhile; ?>
    ]
  }
}
</script>
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save Promotion</button>
        </form>
      </div>
    </div>
  </div>
</body>

</html>
