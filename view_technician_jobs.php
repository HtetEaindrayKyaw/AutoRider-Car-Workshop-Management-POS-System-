<?php
require 'dbconnection.php';
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['admin_id'])) {
  header("Location: adminlogin.php");
  exit();
}

$technicianID = $_GET['id'] ?? '';
if (!$technicianID) {
  echo "Invalid technician ID";
  exit();
}

// Join appointment -> service_appointment -> service to get ServiceName
$stmt = $conn->prepare("SELECT a.*, sa.ServiceID, s.ServiceName, s.EstimatedDuration
  FROM appointment a
  LEFT JOIN service_appointment sa ON a.AppointmentID = sa.AppointmentID
  LEFT JOIN service s ON sa.ServiceID = s.ServiceID
  WHERE a.TechnicianID = ?
  ORDER BY a.AppointmentDate DESC, a.AppointmentTime DESC");
$stmt->bind_param("s", $technicianID);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Technician Jobs</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Assigned Jobs for Technician: <?php echo htmlspecialchars($technicianID); ?></h1>
    <div class="overflow-x-auto">
      <table class="min-w-full bg-white shadow rounded-xl">
        <thead>
          <tr>
            <th class="px-4 py-2 text-left">Date</th>
            <th class="px-4 py-2 text-left">Time</th>
            <th class="px-4 py-2 text-left">Service</th>
            <th class="px-4 py-2 text-left">Duration</th>
            <th class="px-4 py-2 text-left">Status</th>
            <th class="px-4 py-2 text-left">Notes</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
          <tr class="border-t hover:bg-gray-50">
            <td class="px-4 py-2"><?php echo htmlspecialchars($row['AppointmentDate']); ?></td>
            <td class="px-4 py-2"><?php echo htmlspecialchars($row['AppointmentTime']); ?></td>
            <td class="px-4 py-2"><?php echo htmlspecialchars($row['ServiceName'] ?? 'Unknown'); ?></td>
            <td class="px-4 py-2"><?php echo (int)($row['EstimatedDuration'] ?? 0) . ' mins'; ?></td>
            <td class="px-4 py-2">
              <span class="inline-block px-3 py-1 rounded-full text-sm <?php echo $row['Status'] === 'Completed' ? 'bg-green-100 text-green-800' : ($row['Status'] === 'In Progress' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-200 text-gray-700'); ?>">
                <?php echo htmlspecialchars($row['Status']); ?>
              </span>
            </td>
            <td class="px-4 py-2"><?php echo htmlspecialchars($row['RepairNotes']); ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <div class="mt-4">
      <a href="manage_technician.php" class="text-blue-600 hover:underline">&larr; Back to Technician List</a>
    </div>
  </div>
</body>
</html>
