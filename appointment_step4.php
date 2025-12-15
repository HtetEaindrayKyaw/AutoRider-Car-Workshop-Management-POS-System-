<?php
session_start();
require 'dbconnection.php';

// --- Redirects BEFORE nav.php ---
if (!isset($_SESSION['customer_id'], $_SESSION['vehicle_id'], $_SESSION['appointment_id'], $_SESSION['selected_service_ids'])) {
    header("Location: appointment.php");
    exit();
}

$appointmentId = $_SESSION['appointment_id'];
$vehicleId = $_SESSION['vehicle_id'];
$serviceIds = $_SESSION['selected_service_ids'];

// Fetch vehicle details
$vehicleStmt = $conn->prepare("SELECT Make, Model, Year, LicensePlate, VIN FROM vehicle WHERE VehicleID = ?");
$vehicleStmt->bind_param("s", $vehicleId);
$vehicleStmt->execute();
$vehicle = $vehicleStmt->get_result()->fetch_assoc();
$vehicleStmt->close();

if (!$vehicle) {
    $error = "Vehicle details not found. Please go back and re-enter them.";
}

// Fetch selected services
$services = [];
if (!empty($serviceIds)) {
    $placeholders = implode(',', array_fill(0, count($serviceIds), '?'));
    $types = str_repeat('s', count($serviceIds));
    $serviceStmt = $conn->prepare("SELECT ServiceID, ServiceName, Price FROM service WHERE ServiceID IN ($placeholders)");
    $serviceStmt->bind_param($types, ...$serviceIds);
    $serviceStmt->execute();
    $result = $serviceStmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $services[] = $row;
    }
    $serviceStmt->close();
}

// Handle confirmation form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header("Location: confirmation_success.php");
    exit();
}

// --- Only include nav.php AFTER header logic ---
include('nav.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Step 4: Confirm Appointment</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<section class="bg-sky-100 py-16">
  <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center gap-10">
    <div class="md:w-1/2 text-center md:text-left">
      <h2 class="text-4xl font-bold text-blue-800 mb-4">APPOINTMENT BOOKING</h2>
       <p class="text-gray-700 mb-6">
        Confirm your vehicle and services before final submission.
      </p>
    </div>
    <div class="md:w-1/2">
      <img src="Image/Appointment.png" alt="Appointment Illustration" class="w-full max-w-md mx-auto">
    </div>
  </div>
</section>

<main class="max-w-4xl mx-auto mt-24 p-6 bg-white rounded-lg shadow-lg">
  <h2 class="text-3xl font-bold text-center mb-10 text-blue-700">Step 4: Confirm Appointment</h2>

  <div class="flex justify-center mb-8">
    <div class="flex items-center space-x-4">
      <?php foreach ([1, 2, 3, 4] as $step): ?>
        <div class="w-10 h-10 flex items-center justify-center rounded-full border-4 border-blue-600 text-blue-600 font-bold"><?= $step ?></div>
        <?php if ($step < 4): ?><div class="h-1 w-12 bg-blue-600"></div><?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if (isset($error)): ?>
    <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-2 rounded mb-6">
      <?= htmlspecialchars($error) ?>
    </div>
    <a href="appointment_step2.php" class="inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded">Back to Step 2</a>
  <?php else: ?>
    <div class="mb-6">
      <h3 class="font-semibold mb-2 text-lg">Vehicle Details</h3>
      <ul class="list-disc ml-6 text-gray-700 space-y-1">
        <li><strong>Make:</strong> <?= htmlspecialchars($vehicle['Make']) ?></li>
        <li><strong>Model:</strong> <?= htmlspecialchars($vehicle['Model']) ?></li>
        <li><strong>Year:</strong> <?= htmlspecialchars($vehicle['Year']) ?></li>
        <li><strong>License Plate:</strong> <?= htmlspecialchars($vehicle['LicensePlate']) ?></li>
        <li><strong>VIN:</strong> <?= htmlspecialchars($vehicle['VIN']) ?></li>
      </ul>
    </div>

    <div class="mb-6">
      <h3 class="font-semibold mb-2 text-lg">Selected Services</h3>
      <ul class="list-disc ml-6 text-gray-700 space-y-1">
        <?php 
        $total = 0;
        foreach ($services as $srv): 
          $total += $srv['Price'];
        ?>
          <li><?= htmlspecialchars($srv['ServiceName']) ?> - $<?= number_format($srv['Price'], 2) ?></li>
        <?php endforeach; ?>
      </ul>
      <p class="mt-4 text-right font-semibold text-blue-700">Estimated Total: $<?= number_format($total, 2) ?></p>
    </div>

    <form method="POST" class="flex justify-between">
      <a href="appointment_step3.php" class="inline-block px-6 py-2 border border-gray-300 rounded text-gray-700 hover:bg-gray-100">Back</a>
      <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded hover:bg-blue-700 transition">Confirm Appointment</button>
    </form>
  <?php endif; ?>

  <!-- Help or Documentation Section -->
<div class="mt-10 p-6 bg-blue-50 border-l-4 border-blue-400 rounded">
  <h3 class="text-xl font-semibold text-blue-700 mb-2">Need Help with Booking?</h3>
  <p class="text-gray-700 mb-3">
    You can find detailed instructions on how to complete your appointment in our documentation.
  </p>
  <a href="docs/appointment_guide.pdf" target="_blank" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
    📄 View Appointment Guide
  </a>
</div>

</main>
</body>
<?php include('footer.php'); ?>
</html>
