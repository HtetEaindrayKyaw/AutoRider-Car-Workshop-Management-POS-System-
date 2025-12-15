<?php
require 'dbconnection.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}
// Handle customer deletion
if (isset($_GET['delete'])) {
    $customer_id = trim($_GET['delete']);

    if ($customer_id !== '') {
        $stmt = $conn->prepare("DELETE FROM customer WHERE CustomerID = ?");
        if ($stmt) {
            $stmt->bind_param("s", $customer_id);
            $stmt->execute();
            $stmt->close();
        }
        header("Location: manage_customers.php");
        exit();
    }
}


$limit = 6;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_clause = $search ? "AND (FirstName LIKE '%$search%' OR LastName LIKE '%$search%' OR Email LIKE '%$search%')" : "";

$show_inactive = isset($_GET['filter']) && $_GET['filter'] === 'inactive';
$where_clause = $show_inactive ? "WHERE UpdatedAt < NOW() - INTERVAL 30 DAY" : "WHERE 1";

$where_clause .= " $search_clause";

$total_result = $conn->query("SELECT COUNT(*) as count FROM customer $where_clause");
$total_customers_filtered = $total_result->fetch_assoc()['count'];
$total_pages = ceil($total_customers_filtered / $limit);

$result = $conn->query("SELECT * FROM customer $where_clause ORDER BY CreatedAt DESC LIMIT $limit OFFSET $offset");

$total_customers = $conn->query("SELECT COUNT(*) as total FROM customer")->fetch_assoc()['total'];
$inactive_customers = $conn->query("SELECT COUNT(*) as total FROM customer WHERE UpdatedAt < NOW() - INTERVAL 30 DAY")->fetch_assoc()['total'];
$active_customers = $total_customers - $inactive_customers;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Customers - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<div class="flex">
    <?php include('admin_nav.php'); ?>

    <!-- Main Content -->
    <div class="flex-1 p-4 md:ml-12">
        <h1 class="text-2xl font-bold mb-4">Manage Customers</h1>

        <div class="flex flex-wrap gap-4 mb-4">
            <div class="bg-white p-4 rounded shadow w-48 h-24">
                <h4 class="text-sm font-semibold text-gray-600">Total Customers</h4>
                <p class="text-xl font-bold text-blue-700"><?= $total_customers ?></p>
            </div>
            <div class="bg-white p-4 rounded shadow w-48 h-24">
                <h4 class="text-sm font-semibold text-gray-600">Active Customers</h4>
                <p class="text-xl font-bold text-green-600"><?= $active_customers ?></p>
            </div>
            <div class="bg-white p-4 rounded shadow w-48 h-24">
                <h4 class="text-sm font-semibold text-gray-600">Inactive (30+ days)</h4>
                <p class="text-xl font-bold text-orange-500"><?= $inactive_customers ?></p>
            </div>
        </div>

        <div class="mb-4 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
            <div>
                <a href="manage_customers.php" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 mr-2">All Customers</a>
                <a href="manage_customers.php?filter=inactive" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">Inactive (30+ days)</a>
            </div>
            <form method="GET" class="flex">
                <?php if ($show_inactive): ?><input type="hidden" name="filter" value="inactive"><?php endif; ?>
                <input type="text" name="search" placeholder="Search name/email" value="<?= htmlspecialchars($search) ?>" class="px-3 py-2 border border-gray-300 rounded-l-md h-10">
                <button type="submit" class="px-4 py-2 bg-gray-700 text-white rounded-r-md hover:bg-gray-800 h-10">Search</button>
            </form>
        </div>

        <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
            <thead>
                <tr class="bg-blue-100 text-left text-sm uppercase font-semibold text-gray-700">
                    <th class="py-3 px-4">Profile</th>
                    <th class="py-3 px-4">Name</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">Phone</th>
                    <th class="py-3 px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="border-t hover:bg-gray-50">
                        <td class="py-3 px-4">
                            <?php if (!empty($row['profile_Image']) && file_exists("uploads/" . $row['profile_Image'])): ?>
                                <img src="uploads/<?= htmlspecialchars($row['profile_Image']) ?>" class="w-10 h-10 rounded-full object-cover border" alt="Profile">
                            <?php else: ?>
                                <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-blue-700 font-bold">
                                    <?= strtoupper(substr($row['FirstName'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-4"><?= htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']) ?></td>
                        <td class="py-3 px-4"><?= htmlspecialchars($row['Email']) ?></td>
                        <td class="py-3 px-4"><?= htmlspecialchars($row['PhoneNumber']) ?></td>
                        <td class="py-3 px-4 space-x-2">
                            <a href="edit_customer.php?id=<?= $row['CustomerID'] ?>" class="text-blue-600 font-medium hover:underline">Edit</a>
                            <a href="?delete=<?= $row['CustomerID'] ?>" onclick="return confirm('Are you sure to delete this customer?')" class="text-red-600 font-medium hover:underline">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="mt-6 flex justify-center space-x-2">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?<?= $show_inactive ? 'filter=inactive&' : '' ?><?= $search ? 'search=' . urlencode($search) . '&' : '' ?>page=<?= $i ?>" class="px-4 py-2 rounded <?= $i == $page ? 'bg-blue-500 text-white' : 'bg-white text-blue-500 border border-blue-500' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>
</div>
</body>
</html>
