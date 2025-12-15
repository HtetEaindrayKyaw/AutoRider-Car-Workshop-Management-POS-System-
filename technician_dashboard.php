<?php
session_start();
require 'dbconnection.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'Technician') {
  header("Location: adminlogin.php");
  exit();
}

$userId = $_SESSION['admin_id'];
$tech_name = $_SESSION['admin_name'] ?? '';
$tech_email = $_SESSION['admin_email'] ?? '';
$tech_image = $_SESSION['admin_image'] ?? '';
$tech_letter = strtoupper(substr($tech_name, 0, 1));

$stmt = $conn->prepare("SELECT TechnicianID, Specialization, AvailabilityStatus FROM technician WHERE UserID = ?");
$stmt->bind_param("s", $userId);
$stmt->execute();
$tech_info = $stmt->get_result()->fetch_assoc();
$stmt->close();

$tech_id = $tech_info['TechnicianID'] ?? '';
$specialization = $tech_info['Specialization'] ?? 'N/A';
$status = $tech_info['AvailabilityStatus'] ?? 'Unknown';

$appointments = $conn->prepare("
  SELECT 
    a.AppointmentID,
    a.AppointmentDate,
    a.AppointmentTime,
    a.Status,
    a.RepairNotes, 
    CONCAT(c.FirstName, ' ', c.LastName) AS CustomerName,
    c.PhoneNumber,
    c.Email,
    GROUP_CONCAT(s.ServiceName SEPARATOR ', ') AS Services
  FROM appointment a
  JOIN customer c ON a.CustomerID = c.CustomerID
  JOIN service_appointment sa ON a.AppointmentID = sa.AppointmentID
  JOIN service s ON sa.ServiceID = s.ServiceID
  WHERE a.TechnicianID = ?
  GROUP BY a.AppointmentID
  ORDER BY a.AppointmentDate DESC, a.AppointmentTime DESC
");
$appointments->bind_param("s", $tech_id);
$appointments->execute();
$results = $appointments->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Technician Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
  <div class="flex min-h-screen">
    <aside class="w-80 bg-white border-r p-6 flex flex-col gap-6">
      <div class="flex items-center gap-4">
        <?php if ($tech_image && file_exists("uploads/admin_profiles/" . $tech_image)) { ?>
          <img src="uploads/admin_profiles/<?= htmlspecialchars($tech_image) ?>" class="w-12 h-12 rounded-full border object-cover" alt="Profile">
        <?php } else { ?>
          <div class="w-12 h-12 rounded-full bg-gray-200 text-purple-700 flex items-center justify-center font-bold text-lg">
            <?= $tech_letter ?>
          </div>
        <?php } ?>
        <div>
          <h2 class="text-lg font-semibold text-gray-800">Technician</h2>
          <p class="text-sm font-medium text-gray-700"><?= htmlspecialchars($tech_name) ?></p>
        </div>
      </div>
      <div class="border-t pt-4">
        <h3 class="font-medium text-gray-700 mb-1">Specialization</h3>
        <p class="text-sm text-gray-600"><?= htmlspecialchars($specialization) ?></p>
        <h3 class="mt-4 font-medium text-gray-700 mb-1">Availability</h3>
        <p class="text-sm <?= $status === 'Available' ? 'text-green-600' : 'text-red-600' ?>"><?= htmlspecialchars($status) ?></p>
      </div>
      <div class="mt-auto">
        <a href="logout.php" class="text-red-600 text-sm font-medium hover:underline">Logout</a>
      </div>
    </aside>

    <main class="flex-1 p-8 space-y-8">
      <h1 class="text-2xl font-bold text-gray-800">Assigned Appointments</h1>

      <div class="bg-white p-6 rounded-xl shadow">
        <?php if ($results->num_rows === 0): ?>
          <p class="text-gray-500">You currently have no assigned appointments.</p>
        <?php else: ?>
        <div class="overflow-auto">
          <table class="min-w-full border text-sm">
            <thead class="bg-gray-100 text-gray-700">
              <tr>
                <th class="px-4 py-2 text-left">Customer</th>
                <th class="px-4 py-2 text-left">Phone</th>
                <th class="px-4 py-2 text-left">Email</th>
                <th class="px-4 py-2 text-left">Date</th>
                <th class="px-4 py-2 text-left">Time</th>
                <th class="px-4 py-2 text-left">Services</th>
                <th class="px-4 py-2 text-left">Repair Notes</th>
                <th class="px-4 py-2 text-left">Status</th>
                <th class="px-4 py-2 text-left">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $results->fetch_assoc()): ?>
              <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-2"><?= htmlspecialchars($row['CustomerName']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($row['PhoneNumber']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($row['Email']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($row['AppointmentDate']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($row['AppointmentTime']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($row['Services']) ?></td>
                <td class="px-4 py-2"><?= nl2br(htmlspecialchars($row['RepairNotes'] ?? '')) ?></td>
                <td class="px-4 py-2">
                  <form method="POST" action="tech_update_appointment.php" class="space-y-1">
                    <input type="hidden" name="appointment_id" value="<?= htmlspecialchars($row['AppointmentID']) ?>">
                    <select name="status" class="w-full border rounded px-2 py-1 text-sm">
                      <option value="Confirmed" <?= $row['Status'] === 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                      <option value="In Progress" <?= $row['Status'] === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                      <option value="Completed" <?= $row['Status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                    </select>
                    <textarea name="repair_notes" rows="2" class="w-full border rounded px-2 py-1 text-sm"><?= htmlspecialchars($row['RepairNotes'] ?? '') ?></textarea>
                    <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Save</button>
                  </form>
                </td>
                <td class="px-4 py-2">
                  <a href="technician_appointment_details.php?id=<?= $row['AppointmentID'] ?>" class="text-blue-600 hover:underline text-sm">View</a>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
    </main>
  </div>
</body>
</html>