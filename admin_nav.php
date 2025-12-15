<?php
// admin_sidebar.php
// session_start();
$admin_name = $_SESSION['admin_name'] ?? 'Admin';
$admin_email = $_SESSION['admin_email'] ?? '';
$admin_image = $_SESSION['admin_image'] ?? '';
$profile_letter = strtoupper(substr($admin_name, 0, 1));
$current = basename($_SERVER['PHP_SELF']);

require_once 'dbconnection.php';
$notifQuery = $conn->query("SELECT COUNT(*) AS unread FROM notifications WHERE Status = 'Unread' AND CustomerID IS NULL");
$adminUnreadCount = $notifQuery->fetch_assoc()['unread'];

// Count admin-specific unread notifications
$adminNotifCountSql = "SELECT COUNT(*) as count FROM notifications WHERE Status = 'Unread' AND ReceiverType = 'Admin'";
$adminNotifCountResult = $conn->query($adminNotifCountSql);
$adminNotifCount = $adminNotifCountResult->fetch_assoc()['count'] ?? 0;

?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Sidebar</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">
  <div class="min-h-screen flex">
    <aside class="w-64 bg-white shadow-md hidden md:block">
      <div class="p-6 border-b">
        <div class="flex items-center space-x-4">
          <?php if ($admin_image && file_exists("uploads/admin_profiles/" . $admin_image)) { ?>
            <img src="uploads/admin_profiles/<?= htmlspecialchars($admin_image) ?>" class="w-10 h-10 rounded-full border-2 border-white object-cover" alt="Profile">
          <?php } else { ?>
            <div class="w-10 h-10 rounded-full bg-white text-blue-700 flex items-center justify-center font-bold border-2">
              <?= $profile_letter ?>
            </div>
          <?php } ?>
          <div>
            <p class="font-semibold text-gray-800 text-sm"><?= htmlspecialchars($admin_name) ?></p>
            <p class="text-xs text-gray-500 truncate"><?= htmlspecialchars($admin_email) ?></p>
          </div>
        </div>
      </div>

      <nav class="p-6 space-y-1 text-sm">
        <a href="admindashboard.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'admindashboard.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
          <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        
      <a href="admin_notifications.php" class="flex items-center gap-3 px-3 py-2 rounded-md relative transition <?= $current == 'admin_notifications.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
  <i class="fas fa-bell"></i> Notifications
  <?php if ($adminNotifCount > 0): ?>
    <span class="absolute top-1 right-3 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full">
      <?= $adminNotifCount ?>
    </span>
  <?php endif; ?>
</a>



<!--   <?php if ($adminNotifCount > 0): ?>
    <span class="abs<a href="admin_notifications.php" class="relative text-sm text-gray-700 hover:text-blue-600">
  Notifications
  <?php if ($notifCount > 0): ?>
    <span class="absolute -top-2 -right-3 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full">
      <?= $notifCount ?>
    </span>
  <?php endif; ?>
</a>
olute top-0 right-1 bg-red-600 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">
      <?= $adminUnreadCount ?>
    </span>
  <?php endif; ?>
</a> -->

        <a href="manage_customers.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'manage_customers.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
          <i class="fa-solid fa-user"></i> Customers
        </a>
         <a href="manage_staff.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'manage_staff.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
          <i class="fa-solid fa-users"></i> Admin & Staff
        </a>
         <a href="manage_supplier.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'manage_supplier.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
          <i class="fas fa-user-tie"></i> Manage Supplier
        </a>
        <a href="view_appointment_admin.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'view_appointment_admin.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
          <i class="fas fa-calendar-check"></i> Appointments
        </a>
        <!-- <a href="manage_orders.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'manage_orders.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
          <i class="fas fa-box"></i> Orders
        </a> -->
        <a href="manage_inventory.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'manage_inventory.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
          <i class="fas fa-boxes"></i> Inventory
        </a>
        <a href="manage_sales.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'manage_sales.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
          <i class="fas fa-file-invoice-dollar"></i> Manage Sales
        </a>

         <a href="purchase_list.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'purchase_list.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
          <i class="fas fa-boxes"></i> Manage Purchase
        </a>
         <a href="manage_categories.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'manage_categories.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
          <i class="fa-solid fa-list"></i> Categories
        </a>
        <a href="manage_technician.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'manage_technician.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
          <i class="fas fa-user-cog"></i> Technicians
        </a>
        <a href="manage_promotion.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'manage_promotion.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
          <i class="fas fa-tags"></i> Promotions
        </a>
        <a href="manage_brands.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'manage_brands.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
         <i class="fa-solid fa-gift"></i> Brand
        </a>
        <a href="add_service.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'add_service.php' ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-100 hover:text-blue-600' ?>">
          <i class="fas fa-cog"></i> Services
        </a>
        <a href="admin_logout.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition <?= $current == 'adminlogout.php' ? 'bg-red-100 text-red-700 font-semibold' : 'text-red-600 hover:bg-red-100 hover:text-red-700' ?>">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </nav>
    </aside>
  </div>
</body>
</html>
