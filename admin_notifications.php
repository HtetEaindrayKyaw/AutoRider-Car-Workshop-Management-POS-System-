<?php
require 'dbconnection.php';
session_start();

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'Manager') {
  header("Location: adminlogin.php");
  exit();
}

// ✅ Pull updates from `appointment` table
$updatesSql = "
  SELECT 
    a.UpdatedAt AS SentAt,
    CASE 
      WHEN a.UpdatedByRole = 'Technician' THEN 'Technician Update'
      WHEN a.UpdatedByRole = 'Customer' THEN 'Customer Update'
      WHEN a.UpdatedByRole = 'Admin' THEN 'Admin Update'
      ELSE 'System Update'
    END AS NotificationType,
    CONCAT(a.UpdatedByRole, ' changed appointment ', a.AppointmentID, ' to ', a.Status) AS Message
  FROM appointment a
  WHERE a.UpdatedAt > DATE_SUB(NOW(), INTERVAL 7 DAY)
";
$updatesResult = $conn->query($updatesSql);

// ✅ Pull extra manual customer updates (if still used)
$customerSql = "
  SELECT SentAt, 'Customer Update' AS NotificationType, Message
  FROM notifications
  WHERE ReceiverType = 'Admin'
";
$customerResult = $conn->query($customerSql);

// ✅ Pull inventory alerts
$invSql = "
  SELECT UpdatedAt AS SentAt, 'Inventory Alert' AS NotificationType,
         CONCAT(ProductName, ' stock is low (', StockQuantity, ')') AS Message
  FROM inventory
  WHERE StockQuantity < 10
";
$invResult = $conn->query($invSql);

// ✅ Merge & deduplicate notifications
$notifications = [];
$seen = [];

foreach ([$updatesResult, $customerResult, $invResult] as $result) {
  if ($result) {
    while ($row = $result->fetch_assoc()) {
      $key = md5($row['Message'] . $row['SentAt']); // Deduplication key
      if (!isset($seen[$key])) {
        $notifications[] = $row;
        $seen[$key] = true;
      }
    }
  }
}

// ✅ Sort by time descending
usort($notifications, function ($a, $b) {
  return strtotime($b['SentAt']) - strtotime($a['SentAt']);
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Notifications</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <div class="flex">
    <?php include('admin_nav.php'); ?>

    <div class="flex-1 p-6">
      <h1 class="text-3xl font-bold mb-6">Admin Notifications</h1>

      <?php if (count($notifications) === 0): ?>
        <p class="text-gray-500">No recent notifications.</p>
      <?php else: ?>
        <div class="bg-white shadow rounded-xl overflow-hidden">
          <table class="min-w-full text-sm">
            <thead class="bg-gray-100">
              <tr>
                <th class="px-4 py-2 text-left">Type</th>
                <th class="px-4 py-2 text-left">Message</th>
                <th class="px-4 py-2 text-left">Time</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($notifications as $note): ?>
                <tr class="border-t hover:bg-gray-50">
                  <td class="px-4 py-2 font-medium">
                    <?= htmlspecialchars($note['NotificationType']) ?>
                  </td>
                  <td class="px-4 py-2">
                    <?= htmlspecialchars($note['Message']) ?>
                  </td>
                  <td class="px-4 py-2 text-gray-500">
                    <?= date('M d, Y H:i', strtotime($note['SentAt'])) ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
