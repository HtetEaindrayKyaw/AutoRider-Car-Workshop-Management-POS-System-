<?php
// manage_inventory.php
require 'dbconnection.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

//Pagination settings
$itemsPerPage = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $itemsPerPage;

// Count total records
$totalQuery = $conn->query("SELECT COUNT(*) AS total FROM inventory");
$totalRow = $totalQuery->fetch_assoc();
$totalItems = $totalRow['total'];
$totalPages = ceil($totalItems / $itemsPerPage);

// Fetch paginated data
$stmt = $conn->prepare("SELECT * FROM inventory ORDER BY CreatedAt DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $itemsPerPage, $offset);
$stmt->execute();
$productResult = $stmt->get_result();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $res = $conn->query("SELECT MAX(AutoID) AS max_id FROM inventory");
    $nextAutoId = $res->fetch_assoc()['max_id'] + 1;
    $productID = 'Pd_' . str_pad($nextAutoId, 4, '0', STR_PAD_LEFT);

    $productName = $conn->real_escape_string($_POST['product_name']);
    $categoryId = $conn->real_escape_string($_POST['category_id']);
    $brandId = $conn->real_escape_string($_POST['brand_id']);
    $supplierId = $conn->real_escape_string($_POST['supplier_id']);
    $price = floatval($_POST['unit_price']);
    $quantity = intval($_POST['quantity_in_stock']);
    $description = $conn->real_escape_string($_POST['description']);

    $imageName = '';
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $imageName = basename($_FILES['product_image']['name']);
        move_uploaded_file($_FILES['product_image']['tmp_name'], $uploadDir . $imageName);
    }

    $stmt = $conn->prepare("
        INSERT INTO inventory (
            ProductID, ProductName, CategoryID, BrandID, SupplierID, Price,
            StockQuantity, Description, ProductImage, CreatedAt, UpdatedAt
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");

    if ($stmt === false) {
        echo "<p class='text-red-500'>Prepare failed: " . $conn->error . "</p>";
        exit();
    }

    $stmt->bind_param(
        "sssssdiss",
        $productID,
        $productName,
        $categoryId,
        $brandId,
        $supplierId,
        $price,
        $quantity,
        $description,
        $imageName
    );

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Product added successfully!";
        header("Location: manage_inventory.php");
        exit();
    } else {
        echo "<p class='text-red-500'>Insert failed: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

$filter_category = $_GET['category_id'] ?? '';
$filter_supplier = $_GET['supplier_id'] ?? '';
$sort = $_GET['sort'] ?? 'CreatedAt';
$order = $_GET['order'] ?? 'DESC';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$whereClauses = [];
if ($filter_category !== '') {
    $whereClauses[] = "p.CategoryID = '" . $conn->real_escape_string($filter_category) . "'";
}
if ($filter_supplier !== '') {
    $whereClauses[] = "p.SupplierID = '" . $conn->real_escape_string($filter_supplier) . "'";
}
$whereSql = $whereClauses ? "WHERE " . implode(" AND ", $whereClauses) : "";

$totalResult = $conn->query("SELECT COUNT(*) as total FROM inventory p 
    JOIN category c ON p.CategoryID = c.CategoryID 
    JOIN supplier s ON p.SupplierID = s.SupplierID 
    LEFT JOIN brand b ON p.BrandID = b.BrandID
    $whereSql");
$totalProducts = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalProducts / $limit);

$validSorts = ['ProductName', 'Price', 'StockQuantity', 'CreatedAt'];
$sort = in_array($sort, $validSorts) ? $sort : 'CreatedAt';
$order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

$products = $conn->query("SELECT p.*, c.CategoryName, s.SupplierName, b.BrandName
    FROM inventory p
    JOIN category c ON p.CategoryID = c.CategoryID
    JOIN supplier s ON p.SupplierID = s.SupplierID
    LEFT JOIN brand b ON p.BrandID = b.BrandID
    $whereSql
    ORDER BY p.$sort $order
    LIMIT $limit OFFSET $offset");

$categories = [];
$cat_result = $conn->query("SELECT CategoryID, CategoryName FROM category");
while ($row = $cat_result->fetch_assoc()) {
    $categories[] = $row;
}

$suppliers = [];
$sup_result = $conn->query("SELECT SupplierID, SupplierName FROM supplier");
while ($row = $sup_result->fetch_assoc()) {
    $suppliers[] = $row;
}

?>
<!-- ... existing HTML ... -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="flex">
      <?php include('admin_nav.php'); ?>

     <div class="flex-1 p-4 md:ml-12">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">List of Inventory</h2>
            <form method="GET" class="flex space-x-2 mb-6">
                <select name="category_id" class="p-2 border rounded">
                  <option value="">All Categories</option>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['CategoryID'] ?>" <?= ($filter_category == $cat['CategoryID']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['CategoryName']) ?></option>
                  <?php endforeach; ?>
                </select>
                <select name="supplier_id" class="p-2 border rounded">
                  <option value="">All Suppliers</option>
                  <?php foreach ($suppliers as $sup): ?>
                    <option value="<?= $sup['SupplierID'] ?>" <?= ($filter_supplier == $sup['SupplierID']) ? 'selected' : '' ?>><?= htmlspecialchars($sup['SupplierName']) ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Filter</button>
            </form>

        </div>


        <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
            <thead>
                <tr class="bg-sky-100 text-left text-sm uppercase font-semibold text-gray-700">
                    <th class="py-3 px-4">Image</th>
                    <th class="py-3 px-4">Product ID</th>
                    <th class="py-3 px-4">Product Name</th>
                    <th class="py-3 px-4">Category</th>
                    <th class="py-3 px-4">Brand</th>
                    <th class="py-3 px-4">Supplier</th>
                    <th class="py-3 px-4">Unit Price</th>
                    <th class="py-3 px-4">Stock</th>
                    <th class="py-3 px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $products->fetch_assoc()): ?>
                <tr class="border-t hover:bg-gray-50">
                    <td class="py-3 px-4">
                        <?php if (!empty($row['ProductImage']) && file_exists('uploads/products/' . $row['ProductImage'])): ?>
                            <img src="uploads/products/<?= htmlspecialchars($row['ProductImage']) ?>" class="w-12 h-12 rounded object-cover">
                        <?php else: ?>
                            <span class="text-gray-400">No image</span>
                        <?php endif; ?>
                    </td>
                    <td class="py-3 px-4"><?= '' . str_pad($row['ProductID'], 4, '0', STR_PAD_LEFT) ?></td>
                    <td class="py-3 px-4"><?= htmlspecialchars($row['ProductName']) ?></td>
                    <td class="py-3 px-4"><?= htmlspecialchars($row['CategoryName']) ?></td>
                    <td class="py-3 px-4"><?= htmlspecialchars($row['BrandName'] ?? '—') ?></td>
                     <td class="py-3 px-4"><?= htmlspecialchars($row['SupplierName'] ?? '—') ?></td>
                    <td class="py-3 px-4">$<?= number_format($row['Price'], 2) ?></td>
                    <td class="py-3 px-4"><?= $row['StockQuantity'] ?></td>

                    <td class="py-3 px-4 space-x-2">
                        <a href="edit_inventory.php?id=<?= $row['ProductID'] ?>" class="text-blue-600 hover:underline">Edit</a>
                       <a href="delete_inventory.php?id=<?= $row['ProductID'] ?>" onclick="return confirm('Are you sure?')" class="text-red-600 hover:underline">Delete</a>

                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <!-- Pagination -->
    <div class="mt-6 flex justify-center items-center space-x-2">
      <?php if ($page > 1): ?>
        <a href="?page=<?php echo $page - 1; ?>" class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">Previous</a>
      <?php endif; ?>

      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?php echo $i; ?>" class="px-3 py-1 rounded <?php echo $i === $page ? 'bg-blue-500 text-white' : 'bg-gray-200 hover:bg-gray-300'; ?>">
          <?php echo $i; ?>
        </a>
      <?php endfor; ?>

      <?php if ($page < $totalPages): ?>
        <a href="?page=<?php echo $page + 1; ?>" class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">Next</a>
      <?php endif; ?>
    </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <?php if (isset($_SESSION['success_message'])): ?>
<div id="success-modal" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
  <div class="bg-white p-6 rounded-lg shadow-lg text-center max-w-md mx-auto">
    <h2 class="text-xl font-bold text-green-600 mb-4">Success 🎉</h2>
    <p class="text-gray-700 mb-4"><?= $_SESSION['success_message'] ?></p>
    <button onclick="document.getElementById('success-modal').remove();" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">OK</button>
  </div>
</div>
<?php unset($_SESSION['success_message']); ?>
<?php endif; ?>


                <form id="productForm"method="POST" enctype="multipart/form-data" class="mb-6 bg-white p-6 rounded shadow w-full max-w-xl mx-auto mt-8">
                    <h2 class="text-lg font-semibold mb-4">Add New Product</h2>
                    <input type="text" name="product_name" required placeholder="Product Name" class="w-full mb-3 p-2 border rounded">
                    <select name="category_id" required class="w-full mb-3 p-2 border rounded">
                        <option value="">Select Category</option>
                        <?php
                        $cats = $conn->query("SELECT CategoryID, CategoryName FROM category");
                        while ($cat = $cats->fetch_assoc()): ?>
                            <option value="<?= $cat['CategoryID'] ?>"><?= htmlspecialchars($cat['CategoryName']) ?></option>
                        <?php endwhile; ?>
                    </select>
                    <select name="brand_id" required class="w-full mb-3 p-2 border rounded">
                              <option value="">Select Brand</option>
                              <?php
                              $brands = $conn->query("SELECT BrandID, BrandName FROM brand");
                              while ($brand = $brands->fetch_assoc()):
                              ?>
                                <option value="<?= $brand['BrandID'] ?>"><?= htmlspecialchars($brand['BrandName']) ?></option>
                              <?php endwhile; ?>
                    </select>

                    <select name="supplier_id" required class="w-full mb-3 p-2 border rounded">
                        <option value="">Select Supplier</option>
                        <?php
                        $sups = $conn->query("SELECT SupplierID, SupplierName FROM supplier");
                        while ($sup = $sups->fetch_assoc()): ?>
                            <option value="<?= $sup['SupplierID'] ?>"><?= htmlspecialchars($sup['SupplierName']) ?></option>
                        <?php endwhile; ?>
                    </select>
                    <input type="number" step="0.01" name="unit_price" required placeholder="Unit Price" class="w-full mb-3 p-2 border rounded">
                    <div class="mb-3">
  <input type="number" name="quantity_in_stock" id="quantity_in_stock" required placeholder="Quantity In Stock" class="w-full p-2 border rounded">
  <span class="text-red-600 text-sm hidden" id="error_quantity_in_stock">Please enter a valid number.</span>
</div>

                    <textarea name="description"required  placeholder="Description" class="w-full mb-3 p-2 border rounded"></textarea>
                    <input type="file" name="product_image" required accept="image/*" class="w-full mb-3 p-2 border rounded">
                    <button type="submit" name="add_product" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Product</button>
                </form>
                 <div class="flex justify-center items-center">
                  <img src="Image/OIP.png" alt="Product Image" class="w-120 h-120 object-contain border rounded ">
                </div>

            </div>
     </div>
  </div>
</div>

<script>
document.getElementById("productForm").addEventListener("submit", function(event) {
  let hasError = false;
  const qtyInput = document.getElementById("quantity_in_stock");
  const qtyError = document.getElementById("error_quantity_in_stock");

  if (!qtyInput.value.trim() || isNaN(qtyInput.value) || qtyInput.value < 0) {
    qtyError.classList.remove("hidden");
    hasError = true;
  } else {
    qtyError.classList.add("hidden");
  }

  if (hasError) event.preventDefault();
});
</script>

<script>
const modal = document.getElementById("success-modal");
if (modal) {
  setTimeout(() => modal.remove(), 3000);
}
</script>




</body>
</html>
