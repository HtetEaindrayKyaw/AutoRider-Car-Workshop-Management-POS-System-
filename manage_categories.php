<?php
// manage_categories.php
session_start();
require 'dbconnection.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

// Handle Delete (using VARCHAR CategoryID)
if (isset($_GET['delete'])) {
    $delete_id = trim($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM category WHERE CategoryID = ?");
    $stmt->bind_param("s", $delete_id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['success_message'] = "Category deleted successfully!";
    header("Location: manage_categories.php");
    exit();
}

// Handle Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['CategoryName']);
    $desc = trim($_POST['Description']);
    if ($name !== '') {
        $res = $conn->query("SELECT MAX(AutoID) AS max_id FROM category");
        $nextId = $res->fetch_assoc()['max_id'] + 1;
        $categoryID = 'Cat_' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        $stmt = $conn->prepare("INSERT INTO category (CategoryID, CategoryName, Description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $categoryID, $name, $desc);
        $stmt->execute();
        $stmt->close();
        $_SESSION['success_message'] = "Category added successfully!";
        header("Location: manage_categories.php");
        exit();
    }
}

// Handle Update (using VARCHAR CategoryID)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = trim($_POST['CategoryID']);
    $name = trim($_POST['CategoryName']);
    $desc = trim($_POST['Description']);
    $stmt = $conn->prepare("UPDATE category SET CategoryName = ?, Description = ? WHERE CategoryID = ?");
    $stmt->bind_param("sss", $name, $desc, $id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['success_message'] = "Category updated successfully!";
    header("Location: manage_categories.php");
    exit();
}

// Load data
$categories = $conn->query("SELECT * FROM category ORDER BY CreatedAt DESC");
$edit_mode = false;
$edit_category = null;
if (isset($_GET['edit'])) {
    $edit_id = trim($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM category WHERE CategoryID = ?");
    $stmt->bind_param("s", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $edit_mode = true;
        $edit_category = $result->fetch_assoc();
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Categories</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<?php if (isset($_SESSION['success_message'])): ?>
<div id="success-modal" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
    <div class="bg-white p-6 rounded-lg shadow-lg text-center max-w-md mx-auto">
        <h2 class="text-xl font-bold text-green-600 mb-4">Success 🎉</h2>
        <p class="text-gray-700 mb-4"><?= htmlspecialchars($_SESSION['success_message']) ?></p>
        <button onclick="document.getElementById('success-modal').remove();" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">OK</button>
    </div>
</div>
<?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<div class="flex">
    <?php include('admin_nav.php'); ?>

    <div class="flex-1 p-4 md:ml-12">
        <h1 class="text-2xl font-bold text-center mb-6">Manage Product Categories</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left Column: Add/Edit Category Form -->
            <div class="col-span-1 bg-white p-6 shadow rounded">
                <h2 class="text-lg font-semibold mb-2"><?= $edit_mode ? 'Edit Category' : 'Add New Category' ?></h2>
                <form method="POST">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="CategoryID" value="<?= htmlspecialchars($edit_category['CategoryID']) ?>">
                    <?php endif; ?>
                    <input type="text" name="CategoryName" required placeholder="Category Name" value="<?= $edit_mode ? htmlspecialchars($edit_category['CategoryName']) : '' ?>" class="w-full mb-2 p-2 border rounded" />
                    <textarea name="Description" placeholder="Description (optional)" class="w-full mb-2 p-2 border rounded"><?= $edit_mode ? htmlspecialchars($edit_category['Description']) : '' ?></textarea>
                    <button type="submit" name="<?= $edit_mode ? 'update' : 'add' ?>" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        <?= $edit_mode ? 'Update Category' : 'Add Category' ?>
                    </button>
                    <?php if ($edit_mode): ?>
                        <a href="manage_categories.php" class="ml-2 text-gray-500 underline">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Right Column: Category Table -->
            <div class="col-span-2 bg-white p-6 shadow rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-sky-100">
                        <tr>
                            <th class="text-left px-4 py-2">Name</th>
                            <th class="text-left px-4 py-2">Description</th>
                            <th class="text-left px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr class="border-t">
                            <td class="px-4 py-2"><?= htmlspecialchars($cat['CategoryName']) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($cat['Description']) ?></td>
                            <td class="px-4 py-2">
                                <a href="?edit=<?= $cat['CategoryID'] ?>" class="text-blue-600 hover:underline">Edit</a> |
                                <a href="?delete=<?= $cat['CategoryID'] ?>" class="text-red-600 hover:underline" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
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
