<?php
require 'dbconnection.php';
session_start();

// ✅ Check if technician is logged in
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'Technician') {
    header("Location: adminlogin.php");
    exit();
}

$userId = $_SESSION['admin_id'];
$appointmentId = $_GET['id'] ?? null;

if (!$appointmentId) {
    echo "Invalid appointment ID.";
    exit();
}

// ✅ Get technician ID from user ID
$stmt = $conn->prepare("SELECT TechnicianID FROM technician WHERE UserID = ?");
$stmt->bind_param("s", $userId);
$stmt->execute();
$stmt->bind_result($technicianId);
$stmt->fetch();
$stmt->close();

// ✅ Fetch appointment assigned to this technician only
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
  WHERE a.AppointmentID = ? AND a.TechnicianID = ?
  GROUP BY a.AppointmentID
");

$stmt->bind_param("ss", $appointmentId, $technicianId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Unauthorized or appointment not found.";
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Technician - Appointment Details</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <div class="flex min-h-screen">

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
                <td class="p-3">
                  <a href="technician_dashboard.php" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Back</a>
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

        <div class="bg-white p-6 rounded-lg shadow">
          <h3 class="text-lg font-bold mb-4 text-gray-800">Car Details</h3>
          <p class="mb-2">Car Model: <strong><?= htmlspecialchars($row['Make'] . ' ' . $row['Model']) ?></strong></p>
          <p class="mb-2">License Plate: <strong><?= htmlspecialchars($row['LicensePlate']) ?></strong></p>
          <p class="mb-2">Status: <strong><?= htmlspecialchars($row['Status']) ?></strong></p>
        </div>
        <!-- ✅ Supplies Used Section -->
<div class="bg-white p-6 rounded-lg shadow mt-6">
  <h3 class="text-lg font-bold mb-4 text-gray-800">Supplies Used</h3>

  <!-- Supply Add Form -->
  <form action="add_supply_to_appointment.php" method="POST" class="flex flex-wrap gap-4 items-end">
    <input type="hidden" name="appointment_id" value="<?= htmlspecialchars($appointmentId) ?>">
    <input type="hidden" name="technician_id" value="<?= htmlspecialchars($technicianId) ?>">

    <div>
      <label for="product_id" class="block text-sm font-medium text-gray-700">Product</label>
      <select name="product_id" required class="border px-3 py-1 rounded w-64">
        <option value="">-- Select Product --</option>
        <?php
          $products = $conn->query("SELECT ProductID, ProductName FROM inventory WHERE StockQuantity > 0");
          while ($p = $products->fetch_assoc()) {
              echo "<option value='{$p['ProductID']}'>{$p['ProductName']}</option>";
          }
        ?>
      </select>
    </div>

    <div>
      <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
      <input type="number" name="quantity" min="1" class="border px-2 py-1 rounded w-24" required>
    </div>

    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
      ➕ Add Supply
    </button>
  </form>

  <!-- Used Supplies Table -->
  <div class="mt-6">
    <h4 class="text-md font-semibold mb-2 text-gray-700">Supplies Already Added</h4>
    <table class="w-full text-sm border">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-3 py-2 border">Product</th>
          <th class="px-3 py-2 border">Quantity Used</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $supplies = $conn->prepare("
            SELECT i.ProductName, s.QuantityUsed 
            FROM appointment_supplies s
            JOIN inventory i ON s.ProductID = i.ProductID
            WHERE s.AppointmentID = ?
          ");
          $supplies->bind_param("s", $appointmentId);
          $supplies->execute();
          $result = $supplies->get_result();
          while ($supply = $result->fetch_assoc()) {
              echo "<tr>
                      <td class='border px-3 py-2'>{$supply['ProductName']}</td>
                      <td class='border px-3 py-2'>{$supply['QuantityUsed']}</td>
                    </tr>";
          }
        ?>
      </tbody>
    </table>
  </div>
</div>

      </section>
    </main>
  </div>
</body>
</html>
