<?php
require 'dbconnection.php';
session_start();

// Access control
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'Front Desk Staff') {
    header("Location: adminlogin.php");
    exit();
}

$appointmentId = $_GET['id'] ?? null;
if (!$appointmentId) {
    die("Invalid appointment ID.");
}

// Fetch appointment & basic details
$stmt = $conn->prepare("
  SELECT 
    a.*, 
    CONCAT(c.FirstName, ' ', c.LastName) AS CustomerName, 
    c.Email, c.PhoneNumber,
    CONCAT(t.FirstName, ' ', t.LastName) AS TechnicianName,
    v.Make, v.Model, v.LicensePlate
  FROM appointment a
  LEFT JOIN customer c ON a.CustomerID = c.CustomerID
  LEFT JOIN technician t ON a.TechnicianID = t.TechnicianID
  LEFT JOIN vehicle v ON v.CustomerID = c.CustomerID
  WHERE a.AppointmentID = ?
");
$stmt->bind_param("s", $appointmentId);
$stmt->execute();
$appointment = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$appointment) {
    die("Appointment not found.");
}

// Fetch services with price
$services = [];
$serviceTotal = 0;

$serviceStmt = $conn->prepare("
    SELECT s.ServiceName, s.Price 
    FROM service_appointment sa
    JOIN service s ON sa.ServiceID = s.ServiceID
    WHERE sa.AppointmentID = ?
");
$serviceStmt->bind_param("s", $appointmentId);
$serviceStmt->execute();
$serviceResult = $serviceStmt->get_result();
while ($row = $serviceResult->fetch_assoc()) {
    $services[] = $row;
    $serviceTotal += $row['Price'];
}

// Fetch supplies with price
$supplies = [];
$supplyTotal = 0;

$supplyStmt = $conn->prepare("
    SELECT i.ProductName, aps.QuantityUsed, i.Price
    FROM appointment_supplies aps
    JOIN inventory i ON aps.ProductID = i.ProductID
    WHERE aps.AppointmentID = ?
");
$supplyStmt->bind_param("s", $appointmentId);
$supplyStmt->execute();
$supplyResult = $supplyStmt->get_result();
while ($row = $supplyResult->fetch_assoc()) {
    $row['Total'] = $row['QuantityUsed'] * $row['Price'];
    $supplyTotal += $row['Total'];
    $supplies[] = $row;
}

// Tax & total
$subTotal = $serviceTotal + $supplyTotal;
$tax = round($subTotal * 0.045, 2);
$total = round($subTotal + $tax, 2);

// Optional: Update the appointment table with calculated values
$updateStmt = $conn->prepare("UPDATE appointment SET SubTotal = ?, TaxAmount = ?, TotalAmount = ? WHERE AppointmentID = ?");
$updateStmt->bind_param("ddds", $subTotal, $tax, $total, $appointmentId);
$updateStmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Voucher</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @media print {
      .no-print { display: none; }
    }
  </style>
</head>
<body class="bg-gray-100 p-8 text-gray-800 text-sm">
  <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold">Service Voucher</h1>
      <button onclick="window.print()" class="no-print bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">🖨️ Print</button>
    </div>

    <div class="grid md:grid-cols-2 gap-6 mb-6">
      <div>
        <h2 class="font-semibold mb-1">Customer Info</h2>
        <p><strong>Name:</strong> <?= htmlspecialchars($appointment['CustomerName']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($appointment['Email']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($appointment['PhoneNumber']) ?></p>
      </div>
      <div>
        <h2 class="font-semibold mb-1">Appointment Info</h2>
        <p><strong>Date:</strong> <?= htmlspecialchars($appointment['AppointmentDate']) ?></p>
        <p><strong>Time:</strong> <?= htmlspecialchars($appointment['AppointmentTime']) ?></p>
        <p><strong>Technician:</strong> <?= htmlspecialchars($appointment['TechnicianName'] ?? 'Not Assigned') ?></p>
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6 mb-6">
      <div>
        <h2 class="font-semibold mb-1">Vehicle Info</h2>
        <p><strong>Make & Model:</strong> <?= htmlspecialchars($appointment['Make'] . ' ' . $appointment['Model']) ?></p>
        <p><strong>License Plate:</strong> <?= htmlspecialchars($appointment['LicensePlate']) ?></p>
      </div>
    </div>

    <!-- Services -->
    <div class="mb-6">
      <h2 class="font-semibold text-lg mb-2">Services</h2>
      <?php if (!empty($services)): ?>
      <table class="w-full border text-sm">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-3 py-2 border">Service</th>
            <th class="px-3 py-2 border text-right">Price</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($services as $s): ?>
            <tr>
              <td class="px-3 py-2 border"><?= htmlspecialchars($s['ServiceName']) ?></td>
              <td class="px-3 py-2 border text-right">$<?= number_format($s['Price'], 2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <p class="italic text-gray-500">No services added.</p>
      <?php endif; ?>
    </div>

    <!-- Supplies -->
    <div class="mb-6">
      <h2 class="font-semibold text-lg mb-2">Supplies Used</h2>
      <?php if (!empty($supplies)): ?>
      <table class="w-full border text-sm">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-3 py-2 border">Product</th>
            <th class="px-3 py-2 border text-right">Qty</th>
            <th class="px-3 py-2 border text-right">Unit Price</th>
            <th class="px-3 py-2 border text-right">Total</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($supplies as $s): ?>
            <tr>
              <td class="px-3 py-2 border"><?= htmlspecialchars($s['ProductName']) ?></td>
              <td class="px-3 py-2 border text-right"><?= $s['QuantityUsed'] ?></td>
              <td class="px-3 py-2 border text-right">$<?= number_format($s['Price'], 2) ?></td>
              <td class="px-3 py-2 border text-right">$<?= number_format($s['Total'], 2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <p class="italic text-gray-500">No supplies recorded.</p>
      <?php endif; ?>
    </div>

    <!-- Totals -->
    <div class="text-right space-y-1 border-t pt-4">
      <p><strong>Subtotal:</strong> $<?= number_format($subTotal, 2) ?></p>
      <p><strong>Tax (4.5%):</strong> $<?= number_format($tax, 2) ?></p>
      <p class="text-xl font-bold"><strong>Total:</strong> $<?= number_format($total, 2) ?></p>
    </div>
  </div>
</body>
</html>
