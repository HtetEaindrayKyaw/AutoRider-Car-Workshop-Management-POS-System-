<?php
require 'dbconnection.php';
session_start();

if (!isset($_SESSION['admin_id'])) { header("Location: adminlogin.php"); exit(); }

$appointmentId = $_GET['id'] ?? null;
if (!$appointmentId) {
    echo "Invalid appointment ID.";
    exit();
}

$stmt = $conn->prepare("
  SELECT 
    a.*, 
    CONCAT(c.FirstName, ' ', c.LastName) AS CustomerName,
    GROUP_CONCAT(DISTINCT s.ServiceName SEPARATOR ', ') AS ServiceNames,
    t.FirstName AS TechFirst, 
    t.LastName AS TechLast,
    v.Make, v.Model, v.LicensePlate
  FROM appointment a
  LEFT JOIN customer c ON a.CustomerID = c.CustomerID
  LEFT JOIN service_appointment sa ON a.AppointmentID = sa.AppointmentID
  LEFT JOIN service s ON sa.ServiceID = s.ServiceID
  LEFT JOIN technician t ON a.TechnicianID = t.TechnicianID
  LEFT JOIN vehicle v ON v.CustomerID = c.CustomerID
  WHERE a.AppointmentID = ?
  GROUP BY a.AppointmentID
");

$supplies_stmt = $conn->prepare("
    SELECT 
        i.ProductName,
        aps.QuantityUsed,
        CONCAT(t.FirstName, ' ', t.LastName) AS TechnicianName,
        aps.AddedAt
    FROM appointment_supplies aps
    JOIN inventory i ON aps.ProductID = i.ProductID
    LEFT JOIN technician t ON aps.TechnicianID = t.TechnicianID
    WHERE aps.AppointmentID = ?
");

$supplies_stmt->bind_param("s", $appointmentId);
$supplies_stmt->execute();
$supplies_result = $supplies_stmt->get_result();


$stmt->bind_param("s", $appointmentId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Appointment not found.";
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Appointment Management</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
  @media print {
    nav, .no-print, .bg-blue-500, .bg-green-600 {
      display: none !important;
    }
    body {
      margin: 0;
    }
  }
</style>

</head>
<body class="bg-gray-100 min-h-screen">
  <div class="flex min-h-screen">
    <?php include('admin_nav.php'); ?>

    <main class="flex-1 p-6 space-y-6">
      <header>
        <h1 class="text-3xl font-bold text-gray-800">Appointment Management</h1>
      </header>

      <section class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Appointments</h2>
        <div class="overflow-auto">
          <table class="w-full text-left border border-gray-200">
            <thead class="bg-gray-100">
              <tr>
                <th class="p-3 border-b">Customer</th>
                <th class="p-3 border-b">Service</th>
                <th class="p-3 border-b">Technician</th>
                <th class="p-3 border-b">Slot</th>
                <th class="p-3 border-b">Status</th>
                <th class="p-3 border-b">Email Reminder</th>
                <th class="p-3 border-b">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr class="border-t">
                <td class="p-3"><?= htmlspecialchars($row['CustomerName']) ?></td>
                <td class="p-3"><?= htmlspecialchars($row['ServiceNames']) ?></td>
                <td class="p-3"><?= $row['TechFirst'] ? htmlspecialchars($row['TechFirst'] . ' ' . $row['TechLast']) : 'Not Assigned' ?></td>
                <td class="p-3 text-green-600">Slot <?= htmlspecialchars($row['AppointmentID']) ?> (<?= htmlspecialchars($row['Status']) ?>)</td>
                <td class="p-3 text-yellow-600"><?= htmlspecialchars($row['Status']) ?></td>
                  <td>
                    <a href="send_reminders.php?id=<?= urlencode($row['AppointmentID']) ?>"
                       class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600"
                       onclick="return confirm('Send reminder email to customer?')">
                       Send Reminder
                    </a>
                  </td>
                <td class="p-3">
                  <a href="View_appointment_admin.php" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Back</a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-lg shadow">
          <h3 class="text-lg font-bold mb-4 text-gray-800">Appointment Details</h3>
          <p class="mb-2">Customer Name: <strong><?= htmlspecialchars($row['CustomerName']) ?></strong></p>
          <p class="mb-2">Service Name: <strong><?= htmlspecialchars($row['ServiceNames']) ?></strong></p>
          <p class="mb-2">Technician: <strong><?= $row['TechFirst'] ? htmlspecialchars($row['TechFirst'] . ' ' . $row['TechLast']) : 'Not Assigned' ?></strong></p>
          <p class="mb-2">Slot: <strong><?= htmlspecialchars($row['AppointmentID']) ?> (<?= htmlspecialchars($row['Status']) ?>)</strong></p>
        </div>


        <!-- // Show Technician supplies used -->

        <?php if ($supplies_result->num_rows > 0): ?>
  <section class="bg-white p-6 rounded-lg shadow">
    <h3 class="text-lg font-bold mb-4 text-gray-800">Supplies Used</h3>
    <table class="w-full border text-sm">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-4 py-2 border">Product</th>
          <th class="px-4 py-2 border">Quantity</th>
          <th class="px-4 py-2 border">Technician</th>
          <th class="px-4 py-2 border">Used At</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($s = $supplies_result->fetch_assoc()): ?>
        <tr class="border-t">
          <td class="px-4 py-2"><?= htmlspecialchars($s['ProductName']) ?></td>
          <td class="px-4 py-2"><?= htmlspecialchars($s['QuantityUsed']) ?></td>
          <td class="px-4 py-2"><?= htmlspecialchars($s['TechnicianName']) ?></td>
          <td class="px-4 py-2"><?= htmlspecialchars($s['AddedAt']) ?></td>

        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </section>
<?php else: ?>
  <section class="bg-white p-6 rounded-lg shadow">
    <h3 class="text-lg font-bold mb-4 text-gray-800">Supplies Used</h3>
    <p class="text-gray-600">No supplies were recorded for this appointment.</p>
  </section>
<?php endif; ?>


        <div class="bg-white p-6 rounded-lg shadow">
          <h3 class="text-lg font-bold mb-4 text-gray-800">Car Details</h3>
          <p class="mb-2">Car Model: <strong><?= htmlspecialchars($row['Make'] . ' ' . $row['Model']) ?></strong></p>
          <p class="mb-2">License Plate: <strong><?= htmlspecialchars($row['LicensePlate']) ?></strong></p>
          <p class="mb-2">Status: <strong><?= htmlspecialchars($row['Status']) ?></strong></p>
         <?php
// Replace ONLY your existing "Mark as Completed" form block with this:

$status  = trim((string)$row['Status']);
$canMark = ($status === 'Completed');
?>
<form method="POST" action="mark_completed.php">
  <input type="hidden" name="appointment_id" value="<?= htmlspecialchars($appointmentId) ?>">
  <button
    type="submit"
    <?= $canMark ? '' : 'disabled aria-disabled="true"' ?>
    class="<?= $canMark
              ? 'bg-green-600 hover:bg-green-700 text-white'
              : 'bg-gray-300 text-gray-500 cursor-not-allowed' ?> px-4 py-2 rounded mt-4"
    title="<?= $canMark ? 'Mark this appointment as completed' : 'Disabled unless status is Completed' ?>">
    Mark as Completed
  </button>
</form>

        </div>
      <div class="flex gap-4 mt-4">
        <form method="POST" action="export_appointment_csv.php">
          <input type="hidden" name="appointment_id" value="<?= htmlspecialchars($appointmentId) ?>">
          <button type="submit" class="w-40 h-10 bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium rounded">
            Export as CSV
          </button>
        </form>

        <button onclick="window.print()" type="button" class="w-40 h-10 bg-green-500 hover:bg-green-600 text-white text-sm font-medium rounded flex items-center justify-center gap-1">
          🖨️ <span>Print</span>
        </button>
      </div>





</div>

      </section>
    </main>
  </div>
</body>
</html>
