<?php
session_start();
require 'dbconnection.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

$sql = "SELECT UserID, FirstName, LastName, Email, Phone, Role, CreatedAt FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - User List</title>
    
      <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="flex">
    <?php include('admin_nav.php'); ?>
    <main class="flex-1 p-8">
        <h1 class="text-2xl font-bold mb-6">All Users</h1>

        <div class="mb-4 mt-4 ">
  <a href="adminregister.php"
     class="inline-block bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-medium shadow">
    + Add New User
  </a>
</div>

<div class=" rounded-2xl shadow bg-white">
     <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
            <thead>
             <tr class="bg-blue-100 text-left text-sm uppercase font-semibold text-gray-800">

                <th class="px-6 py-4 uppercase">User Profile</th>
                <th class="px-6 py-4 uppercase">User ID</th>
                <th class="px-6 py-4 uppercase">First Name</th>
                <th class="px-6 py-4 uppercase">Last Name</th>
                <th class="px-6 py-4 uppercase">Email</th>
                <th class="px-6 py-4 uppercase">Phone</th>
                <th class="px-6 py-4 uppercase">Role</th>
                <th class="px-6 py-4 uppercase">Created At</th>
                <th class="px-6 py-4 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                      <?php if (!empty($row['ProfileImage'])): ?>
                         <img src="uploads/admin_profiles/<?= htmlspecialchars($row['ProfileImage']) ?>"
                         alt="Profile" class="w-10 h-10 rounded-full object-cover shadow" />
                        <?php else: ?>
                         <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-blue-700 font-bold">
                              <?= strtoupper(substr($row['FirstName'], 0, 1)) ?>
                          </div>
                            <?php endif; ?>
                </td>

                <td class="px-6 py-4 text-gray-800"><?= htmlspecialchars($row['UserID']) ?></td>
                <td class="px-6 py-4 text-gray-800"><?= htmlspecialchars($row['FirstName']) ?></td>
                <td class="px-6 py-4 text-gray-800"><?= htmlspecialchars($row['LastName']) ?></td>
                <td class="px-6 py-4 text-gray-800"><?= htmlspecialchars($row['Email']) ?></td>
                <td class="px-6 py-4 text-gray-800"><?= htmlspecialchars($row['Phone']) ?></td>
                <td class="px-6 py-4 text-gray-800"><?= htmlspecialchars($row['Role']) ?></td>
                <td class="px-6 py-4 text-gray-800"><?= htmlspecialchars($row['CreatedAt']) ?></td>
                <td class="px-6 py-4 flex items-center gap-3">
                    <a href="edit_user.php?UserID=<?= urlencode($row['UserID']) ?>"
                       class="text-blue-600 font-medium hover:underline">Edit</a>
                    <form method="POST" action="delete_user.php" onsubmit="return confirm('Are you sure to delete?');">
                        <input type="hidden" name="UserID" value="<?= htmlspecialchars($row['UserID']) ?>">
                        <button type="submit" class="text-red-600 font-medium hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

    </main>
</div>
</body>

</html>
