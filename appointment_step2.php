<?php
session_start();
require 'dbconnection.php';

// --- Redirect logic BEFORE including nav.php ---
if (!isset($_SESSION['customer_id'])) {
    header("Location: Cus_login.php");
    exit();
}

$selectedServices = $_SESSION['selected_service_ids'] ?? [];
if (empty($selectedServices)) {
    header("Location: appointment.php");
    exit();
}

// Process POST before including nav.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $make = trim($_POST['make'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $year = intval($_POST['year'] ?? 0);
    $license = trim($_POST['license_plate'] ?? '');
    $vin = trim($_POST['vin'] ?? '');
    $customerId = $_SESSION['customer_id'];

    if ($make && $model && $year && $license && $vin) {
        $vehicleId = 'Veh_' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);

        $stmt = $conn->prepare(
            "INSERT INTO vehicle (VehicleID, CustomerID, Make, Model, Year, LicensePlate, VIN)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssiss", $vehicleId, $customerId, $make, $model, $year, $license, $vin);

        if ($stmt->execute()) {
            $_SESSION['vehicle_id'] = $vehicleId;
            header("Location: appointment_step3.php");
            exit();
        } else {
            $error = "Failed to save vehicle info: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $error = "Please fill in all required fields.";
    }
}

// --- Only include nav.php AFTER redirects ---
include('nav.php');

// Fetch services for display
$serviceList = [];
if (!empty($selectedServices) && is_array($selectedServices)) {
    $ids = implode(',', array_map('intval', $selectedServices));
    $result = $conn->query("SELECT ServiceID, ServiceName FROM service WHERE ServiceID IN ($ids)");

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $serviceList[$row['ServiceID']] = $row['ServiceName'];
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Appointment - Step 3</title>
  <script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-gray-100 min-h-screen">
  <!-- Hero Section -->
<section class="bg-sky-100 py-16">
  <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center gap-10">
    <div class="md:w-1/2 text-center md:text-left">
      <h2 class="text-4xl font-bold text-blue-800 mb-4">APPOINTMENT BOOKING</h2>
       <p class="text-gray-700 mb-6">
        Easily schedule and manage your car service appointments online. Choose your services, preferred time slot, and let our team take care of the rest.
      </p>
      <a href="#appointment-form" class="inline-block px-6 py-3 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Appointment</a>
    </div>
    <div class="md:w-1/2">
      <img src="Image/Appointment.png" alt="Appointment Illustration" class="w-full max-w-md mx-auto">
    </div>
  </div>
</section>
  <main class="max-w-4xl mx-auto mt-24 p-6 bg-white rounded-lg shadow-lg">
    <h1 class="text-3xl font-bold text-center mb-10 text-blue-700">Step 2: Vehicle Details</h1>

    <div class="flex justify-center mb-8">
      <div class="flex items-center space-x-4">
        <div class="w-10 h-10 flex items-center justify-center rounded-full border-4 border-blue-600 text-blue-600 font-bold">1</div>
        <div class="h-1 w-12 bg-blue-600"></div>
        <div class="w-10 h-10 flex items-center justify-center rounded-full border-4 border-blue-600 text-blue-600 font-bold">2</div>
        <div class="h-1 w-12 bg-blue-600"></div>
        <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-gray-300 text-gray-500">3</div>
        <div class="h-1 w-12 bg-gray-300"></div>
        <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-gray-300 text-gray-500">4</div>
      </div>
    </div>

    <?php if (isset($error)): ?>
      <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-2 rounded mb-6">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-6">
        <h2 class="text-lg font-semibold mt-4 mb-2">🛠 Selected Services</h2>
        <ul class="list-disc list-inside bg-gray-50 p-4 rounded">
          <?php foreach ($_SESSION['selected_service_ids'] as $id): ?>
            <li><?= htmlspecialchars($serviceList[$id] ?? 'Unknown Service') ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="grid grid-cols-2 gap-2 mb-4">
        <div>
          <label class="block font-medium">Make <span class="text-red-500">*</span></label>
          <input type="text" name="make" class="w-full p-2 border rounded" required>
        </div>
        <div>
          <label class="block font-medium">Model <span class="text-red-500">*</span></label>
          <input type="text" name="model" class="w-full p-2 border rounded" required>
        </div>
        <div>
          <label class="block font-medium" for="year">Year <span class="text-red-500">*</span></label>
          <input type="number" name="year" id="year" min="1900" max="<?= date('Y') ?>" class="w-full p-2 border rounded" required>
          <small id="year_hint" class="text-red-500 text-sm hidden">Enter a valid year between 1900 and <?= date('Y') ?>.</small>
        </div>
        <div>
          <label class="block font-medium" for="license_plate">License Plate <span class="text-red-500">*</span></label>
          <input type="text" name="license_plate" id="license_plate" class="w-full p-2 border rounded" required>
          <small id="license_hint" class="text-red-500 text-sm hidden">Must include letters and numbers.</small>
        </div>
        <div class="col-span-2">
          <label class="block font-medium" for="vin">VIN <span class="text-red-500">*</span></label>
          <input type="text" name="vin" id="vin" class="w-full p-2 border rounded" required>
          <small id="vin_hint" class="text-red-500 text-sm hidden">VIN must be 17 characters (letters & numbers).</small>
        </div>
      </div>

      <div class="flex justify-between">
        <a href="appointment.php" class="inline-block px-6 py-2 border border-gray-300 rounded text-gray-700 hover:bg-gray-100">Back</a>
        <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded hover:bg-blue-700 transition">Next</button>
      </div>
    </form>
  </main>

  <script>
document.addEventListener("DOMContentLoaded", () => {
  const licenseInput = document.getElementById('license_plate');
  const licenseHint = document.getElementById('license_hint');

  const vinInput = document.getElementById('vin');
  const vinHint = document.getElementById('vin_hint');

  const yearInput = document.getElementById('year');
  const yearHint = document.getElementById('year_hint');
  const currentYear = new Date().getFullYear();

  licenseInput.addEventListener('input', () => {
    const value = licenseInput.value;
    const hasLetter = /[A-Za-z]/.test(value);
    const hasNumber = /\d/.test(value);
    if (hasLetter && hasNumber) {
      licenseHint.classList.add('hidden');
    } else {
      licenseHint.classList.remove('hidden');
    }
  });

  vinInput.addEventListener('input', () => {
    const value = vinInput.value;
    if (/^[A-Za-z0-9]{17}$/.test(value)) {
      vinHint.classList.add('hidden');
    } else {
      vinHint.classList.remove('hidden');
    }
  });

  yearInput.addEventListener('input', () => {
    const year = parseInt(yearInput.value);
    if (year >= 1900 && year <= currentYear) {
      yearHint.classList.add('hidden');
    } else {
      yearHint.classList.remove('hidden');
    }
  });
});
</script>

</body>
<?php include('footer.php'); ?>
</html>
