<?php
// edit_category.php
require 'dbconnection.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

$category = null;
$errors = [];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error_message'] = "Invalid category ID.";
    header("Location: manage_categories.php");
    exit();
}

$categoryId = intval($_GET['id']);

// Fetch the category
$stmt = $conn->prepare("SELECT * FROM category WHERE CategoryID = ?");
$stmt->bind_param("i", $categoryId);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    $_SESSION['error_message'] = "Category not found.";
    header("Location: manage_categories.php");
    exit();
}
$category = $result->fetch_assoc();
$stmt->close();

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['CategoryName']);
    $desc = trim($_POST['Description']);

    if ($name === '') {
        $errors[] = "Category name is required.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE category SET CategoryName = ?, Description = ? WHERE CategoryID = ?");
        $stmt->bind_param("ssi", $name, $desc, $categoryId);
        $stmt->execute();
        $stmt->close();

        $_SESSION['success_message'] = "Category updated successfully!";
        header("Location: manage_categories.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Category</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
<div class="max-w-xl mx-auto bg-white p-6 shadow rounded">
    <h1 class="text-2xl font-bold mb-4">Edit Category</h1>

    <?php if (!empty($errors)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label class="block mb-2 font-medium">Category Name</label>
        <input type="text" name="CategoryName" value="<?= htmlspecialchars($category['CategoryName']) ?>" required class="w-full p-2 border rounded mb-4">

        <label class="block mb-2 font-medium">Description</label>
        <textarea name="Description" class="w-full p-2 border rounded mb-4" required><?= htmlspecialchars($category['Description']) ?></textarea>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
        <a href="manage_categories.php" class="ml-4 text-gray-600 hover:underline">Cancel</a>
    </form>
</div>
</body>
</html>
