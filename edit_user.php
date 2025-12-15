<?php
session_start();
require 'dbconnection.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE users SET FirstName=?, LastName=?, Email=?, Phone=?, Role=? WHERE UserID=?");
    $stmt->bind_param("ssssss", $_POST['FirstName'], $_POST['LastName'], $_POST['Email'], $_POST['Phone'], $_POST['Role'], $_POST['UserID']);
    $stmt->execute();
    header("Location: manage_staff.php?msg=User+Updated");
    exit();
}

if (!isset($_GET['UserID'])) {
    header("Location: manage_staff.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM users WHERE UserID = ?");
$stmt->bind_param("s", $_GET['UserID']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white w-full max-w-xl p-8 rounded-2xl shadow-md">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit User</h2>
        <form method="POST" action="edit_user.php" class="space-y-5">
            <input type="hidden" name="UserID" value="<?= htmlspecialchars($user['UserID']) ?>">

            <div>
                <label class="block text-gray-700 font-semibold mb-1">First Name</label>
                <input type="text" name="FirstName" value="<?= htmlspecialchars($user['FirstName']) ?>"
                    class="w-full bg-gray-50 rounded-xl border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Last Name</label>
                <input type="text" name="LastName" value="<?= htmlspecialchars($user['LastName']) ?>"
                    class="w-full bg-gray-50 rounded-xl border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Email</label>
                <input type="email" name="Email" value="<?= htmlspecialchars($user['Email']) ?>"
                    class="w-full bg-gray-50 rounded-xl border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Phone</label>
                <input type="text" name="Phone" value="<?= htmlspecialchars($user['Phone']) ?>"
                    class="w-full bg-gray-50 rounded-xl border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Role</label>
                <select name="Role"
                    class="w-full bg-gray-50 rounded-xl border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Manager" <?= $user['Role'] === 'Manager' ? 'selected' : '' ?>>Manager</option>
                    <option value="Front Desk Staff" <?= $user['Role'] === 'Front Desk Staff' ? 'selected' : '' ?>>Front Desk Staff</option>
                    <option value="Technician" <?= $user['Role'] === 'Technician' ? 'selected' : '' ?>>Technician</option>
                </select>
            </div>

            <div class="flex justify-between pt-4">
                <a href="manage_staff.php"
                    class="px-5 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 font-medium">Cancel</a>
                <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700">Update User</button>
            </div>
        </form>
    </div>
</body>
</html>
