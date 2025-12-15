<?php
require 'dbconnection.php';
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['admin_id'])) {
  header("Location: adminlogin.php");
  exit();
}

$sql = "
SELECT
  t.TechnicianID,
  CONCAT(t.FirstName, ' ', t.LastName) AS TechnicianName,
  t.Specialization,
  t.AvailabilityStatus,
  COUNT(a.AppointmentID) AS JobCount,
  SUM(s.EstimatedDuration) AS TotalMinutes
FROM technician t
LEFT JOIN appointment a ON t.TechnicianID = a.TechnicianID
LEFT JOIN service_appointment sa ON a.AppointmentID = sa.AppointmentID
LEFT JOIN service s ON sa.ServiceID = s.ServiceID
GROUP BY t.TechnicianID
ORDER BY t.TechnicianID
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Technician Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="flex">
  <?php include('admin_nav.php'); ?>
  <div class="flex-1 container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6">Technician Management</h1>

    <div class="overflow-x-auto">
      <table class="min-w-full bg-white shadow-md rounded-xl">
        <thead>
          <tr>
            <th class="px-6 py-3 text-left">Technician ID</th>
            <th class="px-6 py-3 text-left">Name</th>
            <th class="px-6 py-3 text-left">Specialization</th>
            <th class="px-6 py-3 text-left">Availability</th>
            <th class="px-6 py-3 text-left">Assigned Jobs</th>
            <th class="px-6 py-3 text-left">Total Workload (min)</th>
            <th class="px-6 py-3 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
            <?php if (!empty($row['TechnicianID'])): ?>
            <tr class="border-t hover:bg-gray-50">
              <td class="px-6 py-4"><?php echo htmlspecialchars($row['TechnicianID'] ?? 'N/A'); ?></td>
              <td class="px-6 py-4"><?php echo htmlspecialchars($row['TechnicianName']); ?></td>
              <td class="px-6 py-4"><?php echo htmlspecialchars($row['Specialization']); ?></td>
              <td class="px-6 py-4">
                <span class="inline-block px-3 py-1 rounded-full text-sm <?php echo $row['AvailabilityStatus'] === 'Available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                  <?php echo $row['AvailabilityStatus']; ?>
                </span>
              </td>
              <td class="px-6 py-4"><?php echo (int)$row['JobCount']; ?></td>
              <td class="px-6 py-4"><?php echo (int)$row['TotalMinutes'] ?: 0; ?></td>
              <td class="px-6 py-4">
                <div class="inline-flex flex-wrap gap-2">
                  <a href="view_technician.php?id=<?php echo urlencode($row['TechnicianID']); ?>"
                     class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded text-sm">View</a>

                  <a href="view_technician_jobs.php?id=<?php echo urlencode($row['TechnicianID']); ?>"
                     class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded text-sm">Jobs</a>

                  <a href="#"
                     onclick="loadEditModal('<?php echo $row['TechnicianID']; ?>')"
                     class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">Edit</a>

                  <a href="delete_user.php?id=<?php echo urlencode($row['TechnicianID']); ?>"
                     onclick="return confirm('Are you sure you want to delete this technician?');"
                     class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Delete</a>
                </div>
              </td>

            </tr>
            <?php endif; ?>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Container for modals -->
<div id="modalContainer" class="hidden fixed inset-0 z-50"></div>

<script>
function loadEditModal(technicianID) {
  const container = document.getElementById('modalContainer');
  fetch(`edit_technician.php?id=${technicianID}`)
    .then(res => res.text())
    .then(html => {
      container.innerHTML = html;
      container.classList.remove('hidden');
    });
}
</script>

</body>
</html>
