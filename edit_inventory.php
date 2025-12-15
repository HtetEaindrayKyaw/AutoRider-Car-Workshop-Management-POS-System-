<?php
// edit_inventory.php
require 'dbconnection.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$product_id = isset($_GET['id']) ? trim($_GET['id']) : '';
if ($product_id === '') {
    die("Invalid Product ID");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_product'])) {
    $name = trim($_POST['product_name']);
    $category = trim($_POST['category_id']);
    $brand = trim($_POST['brand_id']);
    $supplier = trim($_POST['supplier_id']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $description = trim($_POST['description']);

    $imageName = $_POST['existing_image'];
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $imageName = basename($_FILES['product_image']['name']);
        move_uploaded_file($_FILES['product_image']['tmp_name'], $uploadDir . $imageName);
    }

    $stmt = $conn->prepare("UPDATE inventory SET ProductName=?, CategoryID=?, BrandID=?, SupplierID=?, Price=?, StockQuantity=?, Description=?, ProductImage=?, UpdatedAt=NOW() WHERE ProductID=?");
    $stmt->bind_param("sssssdiss", $name, $category, $brand, $supplier, $price, $stock, $description, $imageName, $product_id);

    $stmt->execute();

    $_SESSION['success_message'] = "Product updated successfully!";
    header("Location: manage_inventory.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM inventory WHERE ProductID = ?");
$stmt->bind_param("s", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
if (!$product) {
    die("Product not found.");
}

$categories = $conn->query("SELECT CategoryID, CategoryName FROM category");
$brands = $conn->query("SELECT BrandID, BrandName FROM brand");
$suppliers = $conn->query("SELECT SupplierID, SupplierName FROM supplier");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Edit Product</h1>
        <form method="POST" enctype="multipart/form-data">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="hidden" name="existing_image" value="<?= htmlspecialchars($product['ProductImage']) ?>">
                <div>
                    <label class="font-semibold">Product Name</label>
                    <input type="text" name="product_name" value="<?= htmlspecialchars($product['ProductName']) ?>" required class="w-full p-2 border rounded">
                </div>
                <div>
                    <label class="font-semibold">Category</label>
                    <select name="category_id" class="w-full p-2 border rounded">
                        <?php while ($cat = $categories->fetch_assoc()): ?>
                            <option value="<?= $cat['CategoryID'] ?>" <?= $cat['CategoryID'] == $product['CategoryID'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['CategoryName']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="font-semibold">Brand</label>
                    <select name="brand_id" class="w-full p-2 border rounded">
                        <?php while ($brand = $brands->fetch_assoc()): ?>
                            <option value="<?= $brand['BrandID'] ?>" <?= $brand['BrandID'] == $product['BrandID'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($brand['BrandName']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="font-semibold">Supplier</label>
                    <select name="supplier_id" class="w-full p-2 border rounded">
                        <?php while ($sup = $suppliers->fetch_assoc()): ?>
                            <option value="<?= $sup['SupplierID'] ?>" <?= $sup['SupplierID'] == $product['SupplierID'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($sup['SupplierName']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="font-semibold">Price</label>
                    <input type="number" step="0.01" name="price" value="<?= $product['Price'] ?>" class="w-full p-2 border rounded">
                </div>
                <div>
                    <label class="font-semibold">Stock</label>
                    <input type="number" name="stock" value="<?= $product['StockQuantity'] ?>" class="w-full p-2 border rounded">
                </div>
            </div>
            <div class="mt-4">
                <label class="font-semibold">Description</label>
                <textarea name="description" class="w-full p-2 border rounded" rows="3"><?= htmlspecialchars($product['Description']) ?></textarea>
            </div>
            <div class="mt-4">
                <label class="font-semibold">Change Image</label>
                <input type="file" name="product_image" class="w-full p-2 border rounded">
            </div>
            <div class="mt-6 text-right">
                <button type="submit" name="edit_product" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update Product</button>
            </div>
        </form>
    </div>
</body>
</html>
