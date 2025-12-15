<?php
session_start();
if (!isset($_SESSION['appointment_id'])) {
    header("Location: appointment.php");
    exit();
}
$appointmentId = $_SESSION['appointment_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Appointment Confirmed</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
</head>
<body class="bg-blue-50 min-h-screen flex items-center justify-center">
  <div class="bg-white p-10 rounded-lg shadow-md max-w-xl text-center">
    <lottie-player src="https://assets10.lottiefiles.com/packages/lf20_touohxv0.json" background="transparent" speed="1" style="width: 150px; height: 150px;" loop autoplay></lottie-player>
    <h1 class="text-2xl font-bold text-blue-700 mt-4">Appointment Confirmed!</h1>
    <p class="mt-2 text-gray-700">Thank you for booking your appointment. We have received your request and will contact you shortly.</p>
    <p class="mt-4 text-sm text-gray-500">Appointment Reference ID: <span class="font-medium">#<?= htmlspecialchars($appointmentId) ?></span></p>

    <a href="Home.php" class="inline-block mt-6 bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Back to Home</a>
  </div>
</body>
</html>
