<?php
// manage_brands.php
require 'dbconnection.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

// Handle Add Brand
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['brand_name'])) {
    $brandName = trim($_POST['brand_name']);

    if ($brandName !== '') {
        // Generate new BrandID (e.g., Brd_0001)
        $result = $conn->query("SELECT MAX(AutoID) AS max_id FROM brand");
        $nextAutoId = $result->fetch_assoc()['max_id'] + 1;
        $brandID = 'Brd_' . str_pad($nextAutoId, 4, '0', STR_PAD_LEFT);

        $stmt = $conn->prepare("INSERT INTO brand (BrandID, BrandName) VALUES (?, ?)");
        $stmt->bind_param("ss", $brandID, $brandName);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Brand added successfully!";
        } else {
            $_SESSION['success_message'] = "Failed to add brand: " . $stmt->error;
        }
        header("Location: manage_brands.php");
        exit();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $deleteID = $_GET['delete'];

    // Check if brand is used in inventory
    $check = $conn->prepare("SELECT COUNT(*) FROM inventory WHERE BrandID = ?");
    $check->bind_param("s", $deleteID);
    $check->execute();
    $check->bind_result($count);
    $check->fetch();
    $check->close();

    if ($count > 0) {
        $_SESSION['success_message'] = "Cannot delete brand: it's used in inventory.";
    } else {
        $stmt = $conn->prepare("DELETE FROM brand WHERE BrandID = ?");
        $stmt->bind_param("s", $deleteID);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Brand deleted successfully.";
        } else {
            $_SESSION['success_message'] = "Failed to delete brand: " . $stmt->error;
        }
    }
    header("Location: manage_brands.php");
    exit();
}

$brands = $conn->query("SELECT * FROM brand ORDER BY BrandName ASC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Brands</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="flex">
  <?php include('admin_nav.php'); ?>
  <div class="flex-1 p-4 md:ml-4">
    <div class="max-w-3xl mx-auto bg-white shadow rounded-xl p-6">
      <h1 class="text-2xl font-bold mb-4">Manage Brands</h1>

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

      <form method="POST" class="flex gap-4 mb-6">
        <input type="text" name="brand_name" required placeholder="Enter brand name" class="border rounded px-3 py-2 w-full">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add</button>
      </form>

      <table class="w-full text-sm text-left border">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4 py-2 border">#</th>
            <th class="px-4 py-2 border">Brand ID</th>
            <th class="px-4 py-2 border">Brand Name</th>
            <th class="px-4 py-2 border">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; while ($row = $brands->fetch_assoc()): ?>
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border"><?= $i++ ?></td>
            <td class="px-4 py-2 border"><?= htmlspecialchars($row['BrandID']) ?></td>
            <td class="px-4 py-2 border"><?= htmlspecialchars($row['BrandName']) ?></td>
            <td class="px-4 py-2 border">
              <a href="?delete=<?= $row['BrandID'] ?>" onclick="return confirm('Are you sure to delete this brand?')" class="text-red-600 hover:underline">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>

    </div>
  </div>
</div>
<script>
const modal = document.getElementById("success-modal");
if (modal) {
  setTimeout(() => modal.remove(), 3000);
}
</script>
</body>
</html>
