<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require 'dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $selectedServices = $_POST['services'] ?? [];

  if (!empty($selectedServices)) {
    $_SESSION['selected_service_ids'] = array_map('trim', $selectedServices);
    header("Location: appointment_step2.php");
    exit();
  } else {
    $error = "Please choose at least one service.";
  }
}

include('nav.php'); // move AFTER headers
$services = $conn->query("SELECT ServiceID, ServiceName FROM service");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Appointment - Step 1</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    html {
      scroll-behavior: smooth;
    }
  </style>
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

<!-- Appointment Form Section -->
<section id="appointment-form" class="max-w-4xl mx-auto mt-24 p-6 bg-white rounded-lg shadow-lg">
  <h1 class="text-3xl font-bold text-center mb-10 text-blue-700">Step 1: Select Services</h1>

  <div class="flex justify-center mb-8">
    <div class="flex items-center space-x-4">
      <div class="w-10 h-10 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold">1</div>
      <div class="w-16 h-1 bg-blue-500"></div>
      <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold">2</div>
      <div class="w-16 h-1 bg-gray-200"></div>
      <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold">3</div>
      <div class="w-16 h-1 bg-gray-200"></div>
      <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold">4</div>
    </div>
  </div>

  <?php if (!empty($error)): ?>
    <p class="text-red-500 text-center mb-4"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="POST">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <?php while ($row = $services->fetch_assoc()): ?>
        <label class="flex items-center bg-gray-50 p-4 rounded shadow cursor-pointer">
          <input type="checkbox" name="services[]" value="<?= $row['ServiceID'] ?>" class="mr-3">
          <span class="text-lg text-gray-800"><?= htmlspecialchars($row['ServiceName']) ?></span>
        </label>
      <?php endwhile; ?>
    </div>

    <div class="flex justify-between pt-10">
      <a href="Home.php" class="px-6 py-2 bg-gray-200 rounded hover:bg-gray-300">Back</a>
      <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Next</button>
    </div>
  </form>
</section>

<?php include('footer.php'); ?>
</body>
</html>
